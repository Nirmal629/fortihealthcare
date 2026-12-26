<?php

namespace App\Services\Backend\Reports;

use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CustomerAnalyticsService
{
  public function __construct() {}

  public function viewData()
  {
    return [
      'pageTitle' => 'Customer Analytics',
      'cardHeader' => 'Customer Analytics Dashboard',
    ];
  }
  public function customerAnalyticsServiceJson1($dateRange = null)
  {
    $startDate = $dateRange
      ? Carbon::parse($dateRange->start_date)->startOfDay()
      : Carbon::now()->startOfMonth();

    $endDate = $dateRange
      ? Carbon::parse($dateRange->end_date)->endOfDay()
      : Carbon::now()->endOfMonth();

    $labels = [];
    $newCustomerData = [];
    $returningCustomerData = [];

    for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
      // $labels[] = $date->format('d M');
      $labels[] = $date->format('l');


      $newCustomerCount = User::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
        ->whereDoesntHave('orders')
        ->count();



      $returningCustomerCount = Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
        ->whereExists(function ($q) {
          $q->select(DB::raw(1))
            ->from('orders as o2')
            ->whereColumn('o2.user_id', 'orders.user_id')
            ->where('o2.created_at', '<', now()->startOfWeek());
        })
        ->distinct('user_id')
        ->ddRawSql();


      $newCustomerData[] = $newCustomerCount;
      $returningCustomerData[] = $returningCustomerCount;
    }


    return response()->json([
      'series' => [
        [
          'name' => 'New Customer',
          'data' => $newCustomerData
        ],
        [
          'name' => 'Returning Customer',
          'data' => $returningCustomerData
        ]
      ],
      'chart' => [
        'type' => 'line',
        'height' => 350,
        'toolbar' => [
          'show' => true,
          'export' => [
            'csv' => [
              'filename' => 'customer-analytics-' . now()->format('Y-m-d_H-i-s')
            ]
          ],
          'tools' => [
            'download' => false
          ]
        ]
      ],
      'stroke' => [
        'curve' => 'smooth',
        'width' => 3
      ],
      'xaxis' => [
        'categories' => $labels
      ],
      'colors' => ['#3b82f6', '#10b981'],
      'legend' => [
        'position' => 'top',
        'horizontalAlign' => 'left'
      ],
      'dataLabels' => [
        'enabled' => false
      ],
    ], 200, [], JSON_NUMERIC_CHECK);
  }
  public function customerAnalyticsServiceJson($dateRange = null)
  {
    $startDate = $dateRange && !empty($dateRange->start_date)
      ? Carbon::parse($dateRange->start_date)->startOfDay()
      : Carbon::now()->startOfWeek()->startOfDay();

    $endDate = $dateRange && !empty($dateRange->end_date)
      ? Carbon::parse($dateRange->end_date)->endOfDay()
      : Carbon::now()->endOfWeek()->endOfDay();

    if ($startDate->gt($endDate)) {
      [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
    }

    $analytics = $this->buildCustomerSeries($startDate, $endDate);
    $newTotal = (int) array_sum($analytics['newCustomerData']);
    $returningTotal = (int) $analytics['uniqueReturningCustomers'];
    $combinedTotal = $newTotal + $returningTotal;
    $retentionRate = $analytics['uniqueOrderingCustomers'] > 0
      ? round(($returningTotal / $analytics['uniqueOrderingCustomers']) * 100, 1)
      : 0.0;

    $filenameBase = 'new-vs-returning-customers-' . $startDate->format('Y-m-d') . '-to-' . $endDate->format('Y-m-d');

    return response()->json([
      'series' => [
        [
          'name' => 'New Customers',
          'data' => $analytics['newCustomerData']
        ],
        [
          'name' => 'Returning Customers',
          'data' => $analytics['returningCustomerData']
        ]
      ],
      'chart' => [
        'id' => 'newVsReturningCustomersChart',
        'type' => 'area',
        'height' => 360,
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
      'stroke' => [
        'curve' => 'smooth',
        'width' => 3
      ],
      'fill' => [
        'type' => 'gradient',
        'gradient' => [
          'shadeIntensity' => 1,
          'opacityFrom' => 0.28,
          'opacityTo' => 0.04,
          'stops' => [0, 90, 100]
        ]
      ],
      'markers' => [
        'size' => 4,
        'hover' => [
          'sizeOffset' => 2
        ]
      ],
      'grid' => [
        'borderColor' => '#eef2f6',
        'strokeDashArray' => 4
      ],
      'xaxis' => [
        'type' => 'category',
        'categories' => $analytics['labels'],
        'tickPlacement' => 'on'
      ],
      'yaxis' => [
        [
          'title' => ['text' => 'Customers'],
          'min' => 0,
          'decimalsInFloat' => 0
        ]
      ],
      'colors' => ['#0062d0', '#00a870'],
      'legend' => [
        'position' => 'top',
        'horizontalAlign' => 'left'
      ],
      'dataLabels' => [
        'enabled' => false
      ],
      'summary' => [
        'new_customers' => $newTotal,
        'formatted_new_customers' => number_format($newTotal),
        'returning_customers' => $returningTotal,
        'formatted_returning_customers' => number_format($returningTotal),
        'total_engaged' => $combinedTotal,
        'formatted_total_engaged' => number_format($combinedTotal),
        'retention_rate' => $retentionRate,
        'formatted_retention_rate' => number_format($retentionRate, 1) . '%',
        'granularity' => $analytics['granularity'],
        'start_date' => $startDate->format('Y-m-d'),
        'end_date' => $endDate->format('Y-m-d'),
      ]
    ]);
  }

  /**
   * Build zero-filled hourly, daily, or monthly new & returning customer series.
   */
  private function buildCustomerSeries(Carbon $startDate, Carbon $endDate): array
  {
    $diffDays = (int) $startDate->copy()->startOfDay()->diffInDays($endDate->copy()->startOfDay());

    if ($startDate->isSameDay($endDate)) {
      $bucketExprUser = 'HOUR(created_at)';
      $bucketExprOrder = 'HOUR(orders.created_at)';
      $granularity = 'Hourly';
    } elseif ($diffDays <= 31) {
      $bucketExprUser = 'DATE(created_at)';
      $bucketExprOrder = 'DATE(orders.created_at)';
      $granularity = 'Daily';
    } else {
      $bucketExprUser = "DATE_FORMAT(created_at, '%Y-%m')";
      $bucketExprOrder = "DATE_FORMAT(orders.created_at, '%Y-%m')";
      $granularity = 'Monthly';
    }

    $newRows = User::query()
      ->whereBetween('created_at', [$startDate, $endDate])
      ->selectRaw("{$bucketExprUser} as bucket, COUNT(*) as cnt")
      ->groupByRaw($bucketExprUser)
      ->get()
      ->keyBy('bucket');

    $returningQuery = Order::query()
      ->whereBetween('orders.created_at', [$startDate, $endDate])
      ->whereExists(function ($q) {
        $q->select(DB::raw(1))
          ->from('orders as o2')
          ->whereColumn('o2.user_id', 'orders.user_id')
          ->whereNull('o2.deleted_at')
          ->whereRaw('o2.created_at < orders.created_at');
      });

    $returningRows = (clone $returningQuery)
      ->selectRaw("{$bucketExprOrder} as bucket, COUNT(DISTINCT orders.user_id) as cnt")
      ->groupByRaw($bucketExprOrder)
      ->get()
      ->keyBy('bucket');

    $uniqueReturningCustomers = (clone $returningQuery)
      ->distinct()
      ->count('orders.user_id');

    $uniqueOrderingCustomers = Order::query()
      ->whereBetween('orders.created_at', [$startDate, $endDate])
      ->distinct()
      ->count('orders.user_id');

    $labels = [];
    $newCustomerData = [];
    $returningCustomerData = [];

    if ($startDate->isSameDay($endDate)) {
      for ($hour = 0; $hour < 24; $hour++) {
        $labels[] = $startDate->copy()->setTime($hour, 0)->format('g A');
        $newCustomerData[] = (int) ($newRows->get($hour)->cnt ?? 0);
        $returningCustomerData[] = (int) ($returningRows->get($hour)->cnt ?? 0);
      }
    } elseif ($diffDays <= 31) {
      $multiYear = $startDate->year !== $endDate->year;
      $cursor = $startDate->copy()->startOfDay();
      $endDay = $endDate->copy()->startOfDay();

      while ($cursor->lte($endDay)) {
        $key = $cursor->format('Y-m-d');
        $labels[] = $multiYear ? $cursor->format('M d, Y') : $cursor->format('D, M d');
        $newCustomerData[] = (int) ($newRows->get($key)->cnt ?? 0);
        $returningCustomerData[] = (int) ($returningRows->get($key)->cnt ?? 0);
        $cursor->addDay();
      }
    } else {
      $multiYear = $startDate->year !== $endDate->year;
      $cursor = $startDate->copy()->startOfMonth();
      $endMonth = $endDate->copy()->startOfMonth();

      while ($cursor->lte($endMonth)) {
        $key = $cursor->format('Y-m');
        $labels[] = $multiYear ? $cursor->format('M Y') : $cursor->format('F');
        $newCustomerData[] = (int) ($newRows->get($key)->cnt ?? 0);
        $returningCustomerData[] = (int) ($returningRows->get($key)->cnt ?? 0);
        $cursor->addMonth();
      }
    }

    return [
      'granularity' => $granularity,
      'labels' => $labels,
      'newCustomerData' => $newCustomerData,
      'returningCustomerData' => $returningCustomerData,
      'uniqueReturningCustomers' => (int) $uniqueReturningCustomers,
      'uniqueOrderingCustomers' => (int) $uniqueOrderingCustomers,
    ];
  }
}
