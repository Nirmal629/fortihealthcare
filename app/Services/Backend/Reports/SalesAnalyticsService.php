<?php

namespace App\Services\Backend\Reports;

use App\Models\Order;
use App\Models\OrderProduct;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SalesAnalyticsService
{
  public function __construct() {}

  public function viewData()
  {
    return [
      'pageTitle' => 'Sales Analytics',
      'cardHeader' => 'Sales Analytics',
    ];
  }

  public function getSaleStatusJson($dateRange)
  {
    $start = Carbon::parse($dateRange->start_date)->startOfDay();
    $end = Carbon::parse($dateRange->end_date)->endOfDay();

    if ($start->gt($end)) {
      [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
    }

    $seriesData = $this->buildSaleStatusSeries($start, $end);
    $totalSalesSum = round(array_sum($seriesData['totalSales']), 2);
    $totalOrdersCount = (int) array_sum($seriesData['orderCounts']);
    $avgOrderValue = $totalOrdersCount > 0 ? round($totalSalesSum / $totalOrdersCount, 2) : 0.0;

    $peakSales = 0.0;
    $peakPeriod = '--';
    foreach ($seriesData['totalSales'] as $idx => $amount) {
      if ($amount > $peakSales) {
        $peakSales = $amount;
        $peakPeriod = $seriesData['categories'][$idx] ?? '--';
      }
    }

    $formattedTotalSales = $this->formatCurrency($totalSalesSum);
    $formattedAvgOrderValue = $this->formatCurrency($avgOrderValue);
    $formattedPeakSales = $this->formatCurrency($peakSales);
    $currencySymbol = function_exists('displayPrice')
      ? (preg_replace('/[0-9.,\s-]+/', '', displayPrice(0)) ?: '₹')
      : '₹';

    $filenameBase = 'total-sales-overview-' . $start->format('Y-m-d') . '-to-' . $end->format('Y-m-d');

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
        'id' => 'totalSalesOverviewChart',
        'height' => 360,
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
          'borderRadius' => 5
        ]
      ],
      'fill' => [
        'opacity' => [0.92, 1]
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
      'grid' => [
        'borderColor' => '#eef2f6',
        'strokeDashArray' => 4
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
        'avg_order_value' => $avgOrderValue,
        'formatted_avg_order_value' => $formattedAvgOrderValue,
        'peak_period' => $peakPeriod,
        'formatted_peak_sales' => $formattedPeakSales,
        'granularity' => $seriesData['granularity'],
        'currency_symbol' => $currencySymbol,
        'start_date' => $start->format('Y-m-d'),
        'end_date' => $end->format('Y-m-d')
      ]
    ]);
  }

  /**
   * Build zero-filled hourly, daily, or monthly paid sales buckets for the selected range.
   */
  private function buildSaleStatusSeries(Carbon $start, Carbon $end): array
  {
    $diffDays = (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay());

    $baseQuery = Order::query()
      ->where('payment_status', 1)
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

      return [
        'granularity' => 'Hourly',
        'categories' => $categories,
        'orderCounts' => $orderCounts,
        'totalSales' => $totalSales,
      ];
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

      return [
        'granularity' => 'Daily',
        'categories' => $categories,
        'orderCounts' => $orderCounts,
        'totalSales' => $totalSales,
      ];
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

    return [
      'granularity' => 'Monthly',
      'categories' => $categories,
      'orderCounts' => $orderCounts,
      'totalSales' => $totalSales,
    ];
  }

  private function formatCurrency(float $amount): string
  {
    return function_exists('displayPrice')
      ? displayPrice($amount)
      : '₹' . number_format($amount, 2);
  }

  public function getTopSellingProducts($dateRange)
  {
    $start = Carbon::parse($dateRange->start_date)->startOfDay();
    $end = Carbon::parse($dateRange->end_date)->endOfDay();

    if ($start->gt($end)) {
      [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
    }

    $trends = $this->buildSalesTrendsData($start, $end);
    $itemCount = count($trends['items']);
    $filenameBase = 'sales-trends-' . $start->format('Y-m-d') . '-to-' . $end->format('Y-m-d');

    return response()->json([
      'series' => [
        [
          'name' => 'Order Count',
          'data' => $trends['orderCounts']
        ]
      ],
      'chart' => [
        'id' => 'salesTrendsChart',
        'type' => 'bar',
        'height' => max(360, $itemCount * 52 + 90),
        'toolbar' => [
          'show' => false,
          'export' => [
            'csv' => [
              'filename' => $filenameBase,
              'headerCategory' => 'Product'
            ],
            'png' => [
              'filename' => $filenameBase
            ]
          ],
        ],
      ],
      'xaxis' => [
        'categories' => $trends['categories'],
        'min' => 0,
        'decimalsInFloat' => 0,
        'title' => [
          'text' => 'Order Count'
        ]
      ],
      'yaxis' => [
        [
          'labels' => [
            'maxWidth' => 240,
            'style' => [
              'fontSize' => '13px',
              'fontWeight' => 500
            ]
          ]
        ]
      ],
      'plotOptions' => [
        'bar' => [
          'horizontal' => true,
          'barHeight' => '56%',
          'borderRadius' => 6,
          'distributed' => true,
          'dataLabels' => [
            'position' => 'top'
          ]
        ]
      ],
      'grid' => [
        'borderColor' => '#eef2f6',
        'strokeDashArray' => 4,
        'padding' => [
          'top' => 4,
          'right' => 135,
          'bottom' => 4,
          'left' => 8
        ],
        'xaxis' => [
          'lines' => ['show' => true]
        ],
        'yaxis' => [
          'lines' => ['show' => false]
        ]
      ],
      'dataLabels' => [
        'enabled' => true,
        'textAnchor' => 'start',
        'offsetX' => 6,
        'style' => [
          'fontSize' => '12px',
          'fontWeight' => 600,
          'colors' => ['#334155']
        ],
        'background' => [
          'enabled' => false
        ]
      ],
      'colors' => [
        '#0062d0',
        '#00a870',
        '#4f46e5',
        '#d97706',
        '#0ea5e9',
        '#ec4899',
        '#8b5cf6',
        '#14b8a6',
        '#f97316',
        '#64748b'
      ],
      'legend' => [
        'show' => false
      ],
      'summary' => [
        'has_data' => $itemCount > 0,
        'top_product_name' => $trends['topProductName'],
        'top_product_orders' => $trends['topProductOrders'],
        'top_product_units' => $trends['topProductUnits'],
        'product_count' => $trends['productCount'],
        'total_orders' => $trends['totalOrders'],
        'total_units' => $trends['totalUnits'],
        'total_revenue' => $trends['totalRevenue'],
        'formatted_total_revenue' => $this->formatCurrency($trends['totalRevenue']),
        'items' => $trends['items'],
        'start_date' => $start->format('Y-m-d'),
        'end_date' => $end->format('Y-m-d')
      ]
    ]);
  }

  /**
   * Build top-selling product trends and aggregate range metrics for paid orders.
   */
  private function buildSalesTrendsData(Carbon $start, Carbon $end): array
  {
    $baseQuery = OrderProduct::query()
      ->join('orders', 'order_products.order_id', '=', 'orders.id')
      ->join('product_variants', 'order_products.variant_id', '=', 'product_variants.id')
      ->join('products', 'product_variants.product_id', '=', 'products.id')
      ->whereNull('orders.deleted_at')
      ->whereNull('products.deleted_at')
      ->where('orders.payment_status', 1)
      ->whereBetween('orders.created_at', [$start, $end]);

    $totals = (clone $baseQuery)
      ->selectRaw('COUNT(DISTINCT products.id) as product_count')
      ->selectRaw('COUNT(DISTINCT orders.id) as total_orders')
      ->selectRaw('COALESCE(SUM(order_products.quantity), 0) as total_units')
      ->selectRaw('COALESCE(SUM(order_products.quantity * order_products.sell_price), 0) as total_revenue')
      ->first();

    $topProducts = (clone $baseQuery)
      ->selectRaw('products.id as product_id')
      ->selectRaw('products.name as product_name')
      ->selectRaw('COUNT(DISTINCT orders.id) as order_count')
      ->selectRaw('COALESCE(SUM(order_products.quantity), 0) as units_sold')
      ->selectRaw('COALESCE(SUM(order_products.quantity * order_products.sell_price), 0) as revenue')
      ->groupBy('products.id', 'products.name')
      ->orderByDesc('order_count')
      ->orderByDesc('units_sold')
      ->orderByDesc('revenue')
      ->limit(10)
      ->get();

    $categories = [];
    $orderCounts = [];
    $items = [];

    foreach ($topProducts as $index => $row) {
      $fullName = $row->product_name ?? 'Unnamed Product';
      $orders = (int) $row->order_count;
      $units = (int) $row->units_sold;
      $revenue = round((float) $row->revenue, 2);

      $categories[] = Str::limit($fullName, 50);
      $orderCounts[] = $orders;
      $items[] = [
        'rank' => $index + 1,
        'product_name' => $fullName,
        'short_name' => Str::limit($fullName, 50),
        'order_count' => $orders,
        'formatted_order_count' => number_format($orders),
        'units_sold' => $units,
        'formatted_units_sold' => number_format($units),
        'revenue' => $revenue,
        'formatted_revenue' => $this->formatCurrency($revenue),
      ];
    }

    $topItem = $items[0] ?? null;

    return [
      'categories' => $categories,
      'orderCounts' => $orderCounts,
      'items' => $items,
      'topProductName' => $topItem ? $topItem['product_name'] : '--',
      'topProductOrders' => $topItem ? $topItem['order_count'] : 0,
      'topProductUnits' => $topItem ? $topItem['units_sold'] : 0,
      'productCount' => (int) ($totals->product_count ?? 0),
      'totalOrders' => (int) ($totals->total_orders ?? 0),
      'totalUnits' => (int) ($totals->total_units ?? 0),
      'totalRevenue' => round((float) ($totals->total_revenue ?? 0), 2),
    ];
  }
}
