<?php

namespace App\Services\Backend\Dashboard;

use App\Models\User;
use App\Models\AdminRole;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Models\Promotion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
  public function getDashboardData($adminUser, $startDate = null, $endDate = null)
  {
    $role = AdminRole::getRole($adminUser->id);

    $start = $startDate
      ? Carbon::parse($startDate)->startOfDay()
      : Carbon::now()->startOfYear();

    $end = $endDate
      ? Carbon::parse($endDate)->endOfDay()
      : Carbon::now()->endOfMonth();

    //dd($start, $end);

    // Single query to get all three customer counts
    $customerCounts = User::selectRaw("
        COUNT(*) as total,
        COUNT(CASE WHEN status = 1 THEN 1 END) as active,
        COUNT(CASE WHEN status = 2 THEN 1 END) as inactive
    ")
      ->whereIn('status', [1, 2])
      ->whereBetween('created_at', [$start, $end])
      ->first();

    $stats = tap(new \stdClass, function ($data) use ($start, $end) {
      $data->productCount = ProductVariant::whereBetween('created_at', [$start, $end])->count();
      $data->activePromotionCount = Promotion::where('status', 1)
        ->whereBetween('created_at', [$start, $end])->count();
      $data->totalSalesRevenue = Order::whereBetween('created_at', [$start, $end])->whereIn('order_status', [1, 5])->sum('net_total');
    });

    $skuCount = ProductVariant::whereBetween('created_at', [$start, $end])
      ->distinct('sku')
      ->count('sku');
    // 1. Total category count
    $categoryCount = ProductCategory::whereBetween('created_at', [$start, $end])->count();
    //dd($categoryCount);
    // 2. Categories with sales > 0 (Top Categories)
    $topCategories = ProductCategory::withCount([
      'products as sale_count' => function ($query) use ($start, $end) {
        $query->whereHas('variants.orderDetails', function ($q) use ($start, $end) {
          $q->whereBetween('created_at', [$start, $end]);
        });
      }
    ])
      ->having('sale_count', '>', 0)
      ->orderByDesc('sale_count')
      ->get();



    $totalTopCategorySales = $topCategories->count();
    //dd($totalTopCategorySales);
    // 3. Categories with 0 sales (Weak Categories)
    $zeroSaleCategories = ProductCategory::withCount([
      'products as sale_count' => function ($query) use ($start, $end) {
        $query->whereHas('variants.orderDetails', function ($q) use ($start, $end) {
          $q->whereBetween('created_at', [$start, $end]);
        });
      }
    ])
      ->having('sale_count', '=', 0)
      ->get();

    $totalZeroSaleCount = $zeroSaleCategories->count();

    // $totalCounted = $topCategories->count() + $zeroSaleCategories->count();
    // //$totalCounted = $topCategories->count() + $zeroSaleCategories->count();
    // if ($categoryCount != $totalCounted) {
    //   dd("Category count mismatch", [
    //     'Total from DB' => $categoryCount,
    //     'Top Categories' => $topCategories->count(),
    //     'Zero Sale Categories' => $zeroSaleCategories->count(),
    //     'Combined Total' => $totalCounted,
    //   ]);
    // }

    $ordersQuery = Order::whereBetween('created_at', [$start, $end]);

    $ordersCount = (clone $ordersQuery)->count();
    $ordersCancelCount = (clone $ordersQuery)->where('order_status', 3)->count();
    $ordersConfirmCount = (clone $ordersQuery)->where('order_status', 1)->count();
    $ordersShippingCount = (clone $ordersQuery)->where('order_status', 4)->count();
    $ordersProceedCount = (clone $ordersQuery)->where('order_status', 5)->count();

    $fulfilledOrders = $ordersProceedCount;

    $fulfillmentRate = $ordersCount > 0 ? round(($fulfilledOrders / $ordersCount) * 100, 2) : 0;

    $abandonedCartCount = Cart::where('status', 0) // still in cart (not ordered)
      ->where('is_saved_for_later', 0) // user didn't save it intentionally
      ->where('quantity', '>', 0) // avoid zero-quantity junk
      ->whereNull('deleted_at') // exclude soft-deleted carts
      ->whereBetween('created_at', [$start, $end]) // date range
      ->count();

    $totalSaleVolume = Order::whereIn('order_status', [1, 5]) // confirmed or delivered
      ->whereBetween('created_at', [$start, $end]) // date range
      ->sum('order_total'); // assuming 'total' is your column for order amount

    // pd($totalTopCategorySales);

    return [
      'role' => $role,
      'customersCount' => $customerCounts->total,
      'activecustomersCount' => $customerCounts->active,
      'inactivecustomersCount' => $customerCounts->inactive,
      'productCount' => $stats->productCount,
      'activePromotionCount' => $stats->activePromotionCount,
      'totalSalesRevenue' => displayPrice($stats->totalSalesRevenue),
      'skuCount' => $skuCount,
      'categoryCount' => $categoryCount,
      'totalTopCategorySales' => $totalTopCategorySales,
      'totalWeakCategorySales' => $totalZeroSaleCount,
      'ordersCount' => $ordersCount,
      'ordersCancelCount' => $ordersCancelCount,
      'ordersConfirmCount' => $ordersConfirmCount,
      'ordersShippingCount' => $ordersShippingCount,
      'ordersProceedCount' => $ordersProceedCount,
      'fulfillmentRate' => $fulfillmentRate,
      'abandonedCartCount' => $abandonedCartCount,
      'totalSaleVolume' => displayPrice($totalSaleVolume)
    ];
  }

  public function getRevenue($dateRange)
  {
    $start = Carbon::parse($dateRange->start_date)->startOfDay();
    $end = Carbon::parse($dateRange->end_date)->endOfDay();

    if ($start->gt($end)) {
      [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
    }

    $seriesData = $this->buildRevenueSeries($start, $end);
    $totalSalesSum = round(array_sum($seriesData['totalSales']), 2);
    $totalOrdersCount = (int) array_sum($seriesData['orderCounts']);

    $formattedTotalSales = function_exists('displayPrice')
      ? displayPrice($totalSalesSum)
      : '₹' . number_format($totalSalesSum, 2);

    $currencySymbol = function_exists('displayPrice')
      ? (preg_replace('/[0-9.,\s-]+/', '', displayPrice(0)) ?: '₹')
      : '₹';

    $filenameBase = 'revenue-overview-' . $start->format('Y-m-d') . '-to-' . $end->format('Y-m-d');

    return response()->json([
      'series' => [
        [
          'name' => 'Total Sales',
          'type' => 'column',
          'data' => $seriesData['totalSales']
        ],
        [
          'name' => 'Order Count',
          'type' => 'line',
          'data' => $seriesData['orderCounts']
        ]
      ],
      'chart' => [
        'id' => 'revenueOverviewChart',
        'height' => 350,
        'type' => 'line',
        'zoom' => [
          'enabled' => true,
          'type' => 'x',
          'autoScaleYaxis' => false
        ],
        'toolbar' => [
          'show' => true,
          'autoSelected' => 'zoom',
          'export' => [
            'csv' => [
              'filename' => $filenameBase,
              'headerCategory' => 'Period'
            ],
            'png' => [
              'filename' => $filenameBase
            ]
          ],
          'tools' => [
            'download' => false,
            'selection' => false,
            'zoom' => true,
            'zoomin' => true,
            'zoomout' => true,
            'pan' => true,
            'reset' => true
          ]
        ]
      ],
      'plotOptions' => [
        'bar' => [
          'columnWidth' => '45%',
          'borderRadius' => 4
        ]
      ],
      'stroke' => [
        'width' => [0, 3], // No stroke for column, 3px for line
        'curve' => 'smooth'
      ],
      'markers' => [
        'size' => [0, 4],
        'hover' => [
          'sizeOffset' => 2
        ]
      ],
      'dataLabels' => [
        'enabled' => true,
        'enabledOnSeries' => [0, 1]
      ],
      'xaxis' => [
        'type' => 'category',
        'categories' => $seriesData['categories'],
        'tickPlacement' => 'on'
      ],
      'yaxis' => [
        [
          'title' => ['text' => 'Total Sales (' . $currencySymbol . ')'],
          'min' => 0
        ],
        [
          'opposite' => true,
          'title' => ['text' => 'Order Count'],
          'min' => 0,
          'decimalsInFloat' => 0
        ]
      ],
      'colors' => ['#0062d0', '#00E396'],
      'legend' => [
        'position' => 'top',
        'horizontalAlign' => 'left'
      ],
      'summary' => [
        'total_sales' => $totalSalesSum,
        'formatted_total_sales' => $formattedTotalSales,
        'order_count' => $totalOrdersCount,
        'formatted_order_count' => number_format($totalOrdersCount),
        'currency_symbol' => $currencySymbol,
        'start_date' => $start->format('Y-m-d'),
        'end_date' => $end->format('Y-m-d')
      ]
    ]);
  }

  /**
   * Build zero-filled hourly, daily, or monthly revenue buckets for the given range.
   */
  private function buildRevenueSeries(Carbon $start, Carbon $end): array
  {
    $diffDays = (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay());

    $baseQuery = Order::query()
      ->where('payment_status', 1)
      ->whereIn('order_status', [1, 5])
      ->whereBetween('created_at', [$start, $end]);

    $categories = [];
    $orderCounts = [];
    $totalSales = [];

    if ($start->isSameDay($end)) {
      $rows = $baseQuery
        ->selectRaw('HOUR(created_at) as bucket')
        ->selectRaw('COUNT(*) as order_count')
        ->selectRaw('COALESCE(SUM(net_total), 0) as total_sales')
        ->groupByRaw('HOUR(created_at)')
        ->get()
        ->keyBy('bucket');

      for ($hour = 0; $hour < 24; $hour++) {
        $row = $rows->get($hour);
        $categories[] = $start->copy()->setTime($hour, 0)->format('g A');
        $orderCounts[] = $row ? (int) $row->order_count : 0;
        $totalSales[] = $row ? round((float) $row->total_sales, 2) : 0.0;
      }

      return compact('categories', 'orderCounts', 'totalSales');
    }

    if ($diffDays <= 31) {
      $rows = $baseQuery
        ->selectRaw('DATE(created_at) as bucket')
        ->selectRaw('COUNT(*) as order_count')
        ->selectRaw('COALESCE(SUM(net_total), 0) as total_sales')
        ->groupByRaw('DATE(created_at)')
        ->get()
        ->keyBy('bucket');

      $multiYear = $start->year !== $end->year;
      $cursor = $start->copy()->startOfDay();
      $endDay = $end->copy()->startOfDay();

      while ($cursor->lte($endDay)) {
        $key = $cursor->format('Y-m-d');
        $row = $rows->get($key);
        $categories[] = $multiYear ? $cursor->format('M d, Y') : $cursor->format('M d');
        $orderCounts[] = $row ? (int) $row->order_count : 0;
        $totalSales[] = $row ? round((float) $row->total_sales, 2) : 0.0;
        $cursor->addDay();
      }

      return compact('categories', 'orderCounts', 'totalSales');
    }

    $rows = $baseQuery
      ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bucket")
      ->selectRaw('COUNT(*) as order_count')
      ->selectRaw('COALESCE(SUM(net_total), 0) as total_sales')
      ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
      ->get()
      ->keyBy('bucket');

    $multiYear = $start->year !== $end->year;
    $cursor = $start->copy()->startOfMonth();
    $endMonth = $end->copy()->startOfMonth();

    while ($cursor->lte($endMonth)) {
      $key = $cursor->format('Y-m');
      $row = $rows->get($key);
      $categories[] = $multiYear ? $cursor->format('M Y') : $cursor->format('F');
      $orderCounts[] = $row ? (int) $row->order_count : 0;
      $totalSales[] = $row ? round((float) $row->total_sales, 2) : 0.0;
      $cursor->addMonth();
    }

    return compact('categories', 'orderCounts', 'totalSales');
  }

  /**
   * Build production-safe customer demographics summary & regional breakdown.
   * Deduplicates users across order shipping addresses and saved addresses.
   */
  public function getUserDemographyData(?string $startDate = null, ?string $endDate = null): array
  {
    $start = null;
    $end = null;

    if (!empty($startDate) && !empty($endDate)) {
      try {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        if ($start->gt($end)) {
          [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }
      } catch (\Throwable $e) {
        $start = null;
        $end = null;
      }
    }

    // Active non-deleted customer counts
    $userBase = User::query()->whereIn('status', [1, 2]);
    if ($start && $end) {
      $userBase->whereBetween('created_at', [$start, $end]);
    }
    $userCounts = $userBase->selectRaw("
        COUNT(*) as total_users,
        COUNT(CASE WHEN status = 1 THEN 1 END) as active_users
    ")->first();

    $totalUsers = (int) ($userCounts->total_users ?? 0);
    $activeUsers = (int) ($userCounts->active_users ?? 0);

    // Per-user resolved location & order metrics (deduplicated per user_id)
    $userLocations = [];
    $regionOrders = [];

    $ordersQuery = DB::table('orders')
      ->join('users', 'orders.user_id', '=', 'users.id')
      ->whereNull('orders.deleted_at')
      ->whereNull('users.deleted_at')
      ->whereNotNull('orders.user_id')
      ->select('orders.user_id', 'orders.shipping_address', 'orders.net_total')
      ->orderByDesc('orders.created_at')
      ->orderByDesc('orders.id');

    if ($start && $end) {
      $ordersQuery->whereBetween('orders.created_at', [$start, $end]);
    }

    foreach ($ordersQuery->cursor() as $order) {
      $decoded = is_string($order->shipping_address)
        ? json_decode($order->shipping_address, true)
        : (is_array($order->shipping_address) ? $order->shipping_address : null);

      $state = $this->normalizeRegionName($decoded['state'] ?? $decoded['state_name'] ?? null);
      $country = $this->normalizeRegionName($decoded['country'] ?? $decoded['country_name'] ?? null);

      if ($state === null) {
        continue;
      }

      $uid = (int) $order->user_id;
      if (!isset($userLocations[$uid])) {
        $userLocations[$uid] = [
          'state' => $state,
          'country' => $country ?? 'Unspecified',
        ];
      }

      if (!isset($regionOrders[$state])) {
        $regionOrders[$state] = ['orders' => 0, 'revenue' => 0.0];
      }
      $regionOrders[$state]['orders']++;
      $regionOrders[$state]['revenue'] += (float) ($order->net_total ?? 0);
    }

    // Saved customer addresses (primary first, fallback when customer has no orders in range)
    $addrQuery = DB::table('addresses')
      ->join('users', 'addresses.user_id', '=', 'users.id')
      ->leftJoin('states', 'addresses.state_id', '=', 'states.id')
      ->leftJoin('countries', 'addresses.country_id', '=', 'countries.id')
      ->whereNull('addresses.deleted_at')
      ->whereNull('users.deleted_at')
      ->whereNotNull('addresses.user_id')
      ->select('addresses.user_id', 'states.name as state_name', 'countries.name as country_name', 'addresses.city')
      ->orderByDesc('addresses.primary')
      ->orderByDesc('addresses.id');

    if ($start && $end) {
      $addrQuery->whereBetween('addresses.created_at', [$start, $end]);
    }

    foreach ($addrQuery->cursor() as $addr) {
      $uid = (int) $addr->user_id;
      if (isset($userLocations[$uid])) {
        continue;
      }

      $state = $this->normalizeRegionName($addr->state_name ?? $addr->city ?? null);
      if ($state === null) {
        continue;
      }

      $country = $this->normalizeRegionName($addr->country_name ?? null);
      $userLocations[$uid] = [
        'state' => $state,
        'country' => $country ?? 'Unspecified',
      ];
    }

    // Aggregate per state/region
    $grouped = [];
    $countriesSet = [];
    foreach ($userLocations as $loc) {
      $state = $loc['state'];
      $country = $loc['country'];
      if ($country !== 'Unspecified') {
        $countriesSet[$country] = true;
      }

      if (!isset($grouped[$state])) {
        $grouped[$state] = [
          'state' => $state,
          'country' => $country,
          'user_count' => 0,
          'order_count' => $regionOrders[$state]['orders'] ?? 0,
          'revenue' => round($regionOrders[$state]['revenue'] ?? 0.0, 2),
        ];
      } elseif ($grouped[$state]['country'] === 'Unspecified' && $country !== 'Unspecified') {
        $grouped[$state]['country'] = $country;
      }

      $grouped[$state]['user_count']++;
    }

    uasort($grouped, function ($a, $b) {
      if ($b['user_count'] !== $a['user_count']) {
        return $b['user_count'] <=> $a['user_count'];
      }
      return strcmp($a['state'], $b['state']);
    });

    $mappedUsers = count($userLocations);
    $regions = array_values(array_map(function ($row) use ($mappedUsers) {
      $row['share'] = $mappedUsers > 0 ? round(($row['user_count'] / $mappedUsers) * 100, 1) : 0.0;
      return $row;
    }, $grouped));

    // Chart segments: top 6 states + Other Regions bucket for long tails
    $chartLabels = [];
    $chartSeries = [];
    $maxSlices = 6;
    if (count($regions) > $maxSlices + 1) {
      $topSlices = array_slice($regions, 0, $maxSlices);
      $otherCount = array_sum(array_column(array_slice($regions, $maxSlices), 'user_count'));
      foreach ($topSlices as $slice) {
        $chartLabels[] = $slice['state'];
        $chartSeries[] = $slice['user_count'];
      }
      if ($otherCount > 0) {
        $chartLabels[] = 'Other Regions';
        $chartSeries[] = $otherCount;
      }
    } else {
      foreach ($regions as $slice) {
        $chartLabels[] = $slice['state'];
        $chartSeries[] = $slice['user_count'];
      }
    }

    $topRegion = $regions[0] ?? null;

    return [
      'labels' => $chartLabels,
      'series' => $chartSeries,
      'regions' => $regions,
      'summary' => [
        'total_users' => $totalUsers,
        'active_users' => $activeUsers,
        'mapped_users' => $mappedUsers,
        'coverage_pct' => $totalUsers > 0 ? min(100.0, round(($mappedUsers / $totalUsers) * 100, 1)) : 0.0,
        'total_regions' => count($regions),
        'total_countries' => count($countriesSet),
        'top_region' => $topRegion['state'] ?? 'N/A',
        'top_region_users' => $topRegion['user_count'] ?? 0,
        'top_region_share' => $topRegion['share'] ?? 0.0,
        'total_orders' => array_sum(array_column($regions, 'order_count')),
        'range_label' => ($start && $end)
          ? $start->format('M d, Y') . ' - ' . $end->format('M d, Y')
          : 'All Time',
      ],
    ];
  }

  private function normalizeRegionName(mixed $value): ?string
  {
    if (!is_string($value) && !is_numeric($value)) {
      return null;
    }

    $cleaned = preg_replace('/\s+/', ' ', trim((string) $value));
    if ($cleaned === '' || in_array(strtolower($cleaned), ['null', 'n/a', 'na', 'none', '-'], true)) {
      return null;
    }

    return mb_convert_case($cleaned, MB_CASE_TITLE, 'UTF-8');
  }
}
