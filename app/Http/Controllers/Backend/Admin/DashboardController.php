<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\DateRangeRequest;
use App\Models\{
  Admin,
  AdminRole,
  Cart,
  Inventory,
  Order,
  OrderHistory,
  ProductVariant,
  Roles
};
use App\Services\Backend\Dashboard\DashboardService;
use Illuminate\Http\{
  JsonResponse,
  Request
};
use Illuminate\Support\Facades\{
  DB,
  Response
};
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
  public function __construct(protected DashboardService $dashboardService) {}

  public function index()
  {
    $user = user('admin');
    $excludeIds = [1, $user->id];

    $adminUsers = Admin::select('admins.*')
      ->addSelect([
        'roleNames' => Roles::selectRaw("GROUP_CONCAT(roles.name ORDER BY roles.name SEPARATOR ', ')")
          ->join('admin_role', 'roles.id', '=', 'admin_role.role_id')
          ->whereColumn('admin_role.admin_id', 'admins.id'),

        'role_ids' => AdminRole::selectRaw("GROUP_CONCAT(admin_role.role_id ORDER BY admin_role.role_id SEPARATOR ', ')")
          ->whereColumn('admin_role.admin_id', 'admins.id'),
      ])
      ->whereNotIn('admins.id', $excludeIds)
      ->limit(2)
      ->get();

    $dashboardData = $this->dashboardService->getDashboardData($user);

    return view('backend.pages.dashboard', with([
      'pageTitle' => 'Dashboard',
      'user' => $user,
      'dashboardData' => $dashboardData,
      'adminUsers' => $adminUsers
    ]));
  }

  public function exportStreamed()
  {
    $user = user('admin');
    $excludeIds = [1, $user->id];

    $adminUsers = Admin::select('admins.*')
      ->addSelect([
        'roleNames' => Roles::selectRaw("GROUP_CONCAT(roles.name ORDER BY roles.name SEPARATOR ', ')")
          ->join('admin_role', 'roles.id', '=', 'admin_role.role_id')
          ->whereColumn('admin_role.admin_id', 'admins.id'),

        'role_ids' => AdminRole::selectRaw("GROUP_CONCAT(admin_role.role_id ORDER BY admin_role.role_id SEPARATOR ', ')")
          ->whereColumn('admin_role.admin_id', 'admins.id'),
      ])
      ->whereNotIn('admins.id', $excludeIds)
      ->limit(2)
      ->get();

    $filename = 'admin_users_' . date('Y-m-d H:i:s') . '.csv';

    $response = new StreamedResponse(function () use ($adminUsers) {
      $handle = fopen('php://output', 'w');

      // CSV headers
      fputcsv($handle, [
        'ID',
        'User Name',
        'Email Address',
        'Role',
        'Status',
        'Joined On'
      ]);

      foreach ($adminUsers as $user) {
        $fullName = trim("{$user->first_name} {$user->middle_name} {$user->last_name}");
        fputcsv($handle, [
          $user->id,
          $fullName,
          $user->email,
          $user->roleNames,
          $user->status == 1 ? 'Active' : 'Inactive',
          $user->created_at->format('Y-m-d H:i:s'),
        ]);
      }

      fclose($handle);
    });

    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

    return $response;
  }


  public function filterDashboardData(Request $request)
  {
    $user = user('admin');
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    $dashboardData = $this->dashboardService->getDashboardData($user, $startDate, $endDate);

    return response()->json($dashboardData);
  }

  public function revenueOverviewJson(DateRangeRequest $request)
  {
    return $this->dashboardService->getRevenue($request);
  }

  private function parseInventoryDateRange(Request $request): array
  {
    $startInput = $request->query('start_date', $request->input('start_date'));
    $endInput = $request->query('end_date', $request->input('end_date'));

    try {
      $start = $startInput
        ? Carbon::parse($startInput)->startOfDay()
        : Carbon::now()->startOfMonth()->startOfDay();
      $end = $endInput
        ? Carbon::parse($endInput)->endOfDay()
        : Carbon::now()->endOfMonth()->endOfDay();
    } catch (\Throwable $e) {
      $start = Carbon::now()->startOfMonth()->startOfDay();
      $end = Carbon::now()->endOfMonth()->endOfDay();
    }

    if ($start->gt($end)) {
      [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
    }

    return [$start, $end];
  }

  private function fetchInventoryOverview(?Carbon $start = null, ?Carbon $end = null): array
  {
    $start = $start ?? Carbon::now()->startOfMonth()->startOfDay();
    $end = $end ?? Carbon::now()->endOfMonth()->endOfDay();

    $completed = Order::where('order_status', 5)
      ->whereBetween('updated_at', [$start, $end])
      ->count();
    $inTransit = Order::whereIn('order_status', [1, 4])
      ->whereBetween('updated_at', [$start, $end])
      ->count();
    $inCart = Cart::where('status', 0)
      ->where('is_saved_for_later', 0)
      ->where('quantity', '>', 0)
      ->whereNull('deleted_at')
      ->whereBetween('created_at', [$start, $end])
      ->count();
    $cancelled = Order::where('order_status', 3)
      ->whereBetween('updated_at', [$start, $end])
      ->count();

    return [
      'Completed'  => $completed,
      'In Transit' => $inTransit,
      'In Cart'    => $inCart,
      'Cancelled'  => $cancelled,
    ];
  }

  public function getInventoryOverviewData(Request $request): JsonResponse
  {
    [$start, $end] = $this->parseInventoryDateRange($request);
    $counts = $this->fetchInventoryOverview($start, $end);
    $total = array_sum($counts);
    $newProducts = ProductVariant::whereBetween('created_at', [$start, $end])->count();

    $periodLabel = $start->isSameMonth($end) && $start->isSameDay($start->copy()->startOfMonth()) && $end->isSameDay($end->copy()->endOfMonth())
      ? $start->format('F Y')
      : $start->format('M d, Y') . ' - ' . $end->format('M d, Y');

    return response()->json([
      'series' => array_values($counts),
      'total' => $total,
      'new' => $newProducts,
      'labels' => array_keys($counts),
      'counts' => $counts,
      'period_label' => $periodLabel,
      'start_date' => $start->format('Y-m-d'),
      'end_date' => $end->format('Y-m-d'),
    ]);
  }

  public function exportInventoryCsv(Request $request): StreamedResponse
  {
    [$start, $end] = $this->parseInventoryDateRange($request);
    $counts = $this->fetchInventoryOverview($start, $end);
    $total = array_sum($counts);

    $filename = 'orders_overview_' . $start->format('Y-m-d') . '_to_' . $end->format('Y-m-d') . '.csv';

    $headers = [
      'Content-Type' => 'text/csv',
      'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ];

    $callback = function () use ($counts, $total) {
      $file = fopen('php://output', 'w');
      fputcsv($file, ['Status', 'Items Count', 'Share (%)']);

      foreach ($counts as $status => $count) {
        $share = $total > 0 ? round(($count / $total) * 100, 1) . '%' : '0%';
        fputcsv($file, [$status, $count, $share]);
      }

      fclose($file);
    };

    return response()->stream($callback, 200, $headers);
  }

  // public function getInventoryBarChart()
  // {
  //   $inventories = Inventory::with('product')
  //     ->selectRaw('product_id, SUM(quantity) as total_quantity')
  //     ->groupBy('product_id')
  //     ->whereMonth('created_at', Carbon::now()->month)
  //     ->whereYear('created_at', Carbon::now()->year)
  //     ->orderByDesc('total_quantity')

  //     ->get();

  //   $labels = [];
  //   $series = [];

  //   foreach ($inventories as $inventory) {
  //     $productName = optional($inventory->product)->name ?? 'Unnamed';
  //     $labels[] = Str::limit($productName, 25); // limit long labels
  //     $series[] = (int) $inventory->total_quantity;
  //   }

  //   return response()->json([
  //     'labels' => $labels,
  //     'series' => $series
  //   ]);
  // }

  public function getInventoryBarChart()
  {
    /* $inventories = Inventory::with('variant')->get();

    $variantStatus = [
      'In Stock' => 0,
      'Low Stock' => 0,
      'Out of Stock' => 0,
    ];

    foreach ($inventories as $inventory) {
      if ($inventory->quantity == 0) {
        $variantStatus['Out of Stock']++;
      } elseif ($inventory->quantity < $inventory->threshold) {
        $variantStatus['Low Stock']++;
      } else {
        $variantStatus['In Stock']++;
      }
    }

    $total = array_sum($variantStatus);
    $series = $total > 0
      ? array_map(function ($count) use ($total) {
        return round(($count / $total) * 100, 2);
      }, array_values($variantStatus))  // <--- important
      : [0, 0, 0];

    return response()->json([
      'labels' => array_keys($variantStatus),
      'series' => $series
    ]); */

    $inventories = Inventory::with('variant')->get();

    $variantStatus = [
      'In Stock' => 0,
      'Low Stock' => 0,
      'Out of Stock' => 0,
    ];

    foreach ($inventories as $inventory) {
      if ($inventory->quantity == 0) {
        $variantStatus['Out of Stock']++;
      } elseif ($inventory->quantity < $inventory->threshold) {
        $variantStatus['Low Stock']++;
      } else {
        $variantStatus['In Stock']++;
      }
    }

    $total = array_sum($variantStatus);
    $series = $total > 0
      ? array_map(function ($count) use ($total) {
        return round(($count / $total) * 100, 2);
      }, array_values($variantStatus))
      : [0, 0, 0];

    return response()->json([
      'labels' => array_keys($variantStatus),
      'series' => $series,
      'counts' => array_values($variantStatus) // Add counts array
    ]);
  }

  public function inventoryTurnoverRate(Request $request)
  {
    $startDate = Carbon::parse($request->input('start_date', Carbon::now()->startOfWeek()->toDateString()))->toDateString();
    $endDate = Carbon::parse($request->input('end_date', Carbon::now()->endOfWeek()->toDateString()))->toDateString();

    // Query to get the latest stock (quantity) per product and group by stock level
    $data = Inventory::select(
      'quantity AS stock_left',
      DB::raw('COUNT(*) AS product_count')
    )
      ->whereIn('updated_at', function ($query) use ($startDate, $endDate) {
        $query->select(DB::raw('MAX(updated_at)'))
          ->from('inventories')
          ->whereBetween('updated_at', [$startDate, $endDate])
          ->groupBy('product_variant_id');
      })
      ->whereBetween('updated_at', [$startDate, $endDate])
      ->groupBy('quantity')
      ->orderBy('quantity')
      ->get();

    $labels = [];
    $series = [];

    foreach ($data as $row) {
      $labels[] = $row->stock_left . ' stock left';
      $series[] = $row->product_count;
    }

    return response()->json([
      'labels' => $labels,
      'series' => $series,
      'message' => empty($labels) ? 'No stock data available for the selected date range.' : null
    ]);
  }
  public function getUserDemographyChart(Request $request): JsonResponse
  {
    $data = $this->dashboardService->getUserDemographyData(
      $request->query('startDate'),
      $request->query('endDate')
    );

    return response()->json($data);
  }

  public function exportUserDemography(Request $request)
  {
    $data = $this->dashboardService->getUserDemographyData(
      $request->query('startDate'),
      $request->query('endDate')
    );

    $csvData = [];
    $csvData[] = ['State / Region', 'Country', 'Unique Users', 'Share (%)', 'Orders', 'Revenue'];

    foreach ($data['regions'] as $row) {
      $csvData[] = [
        $row['state'],
        $row['country'],
        $row['user_count'],
        $row['share'] . '%',
        $row['order_count'],
        number_format((float) $row['revenue'], 2, '.', ''),
      ];
    }

    $filename = 'user_demography_' . date('Y-m-d_H-i-s') . '.csv';

    $handle = fopen('php://temp', 'r+');
    foreach ($csvData as $line) {
      fputcsv($handle, $line);
    }
    rewind($handle);
    $content = stream_get_contents($handle);
    fclose($handle);

    return Response::make($content, 200, [
      'Content-Type' => 'text/csv',
      'Content-Disposition' => "attachment; filename=\"$filename\"",
    ]);
  }
}
