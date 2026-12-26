<?php

namespace App\Livewire\Reports;

use App\Livewire\BaseComponent;
use App\Models\OrderProduct;
use App\Models\ProductCategory;

class TopSellingProductsTable extends BaseComponent
{
  public $filename = '';
  public $isDashboard = false;
  public $categoryId = '';
  public $minOrders = '';
  public $minSales = '';

  public function mount($isDashboard = false)
  {
    $this->isDashboard = (bool) $isDashboard;
  }

  public $columnsWithAliases = [
    'sl' => 'Sl.',
    'variant->category->title' => 'Category',
    'variant->name' => 'Variant Name',
    'variant->sku' => 'SKU',
    'order_count' => 'Order Count',
    'total_sales' => 'Total Sales',
  ];

  public function __construct()
  {
    $this->sortColumn = 'order_count';
    $this->sortDirection = 'DESC';
  }

  public function getQuery($filtered = false)
  {
    $query = OrderProduct::with('variant.product')
      ->select('variant_id')
      ->selectRaw('COUNT(*) as order_count')
      ->selectRaw('SUM(sell_price) as total_sales')
      ->groupBy('variant_id')
      ->orderBy($this->sortColumn ?? 'order_count', $this->sortDirection ?? 'desc');

    if ($filtered) {
      $query->when($this->search, function ($q) {
        $q->where(function ($sub) {
          $sub->search($this->search);
        });
      })
        ->when($this->categoryId !== '' && $this->categoryId !== null && is_numeric($this->categoryId), function ($q) {
          $q->whereHas('variant.product', function ($pq) {
            $pq->where('category_id', (int) $this->categoryId);
          });
        })
        ->when($this->startDate && $this->endDate, function ($q) {
          $q->whereBetween('created_at', [$this->startDate, $this->endDate]);
        })
        ->when($this->minOrders !== '' && $this->minOrders !== null && is_numeric($this->minOrders), function ($q) {
          $q->havingRaw('COUNT(*) >= ?', [(int) $this->minOrders]);
        })
        ->when($this->minSales !== '' && $this->minSales !== null && is_numeric($this->minSales), function ($q) {
          $q->havingRaw('SUM(sell_price) >= ?', [(float) $this->minSales]);
        });
    }

    return $query;
  }

  public function applyModalFilters($search = '', $categoryId = '', $start = null, $end = null, $minOrders = '', $minSales = '', $sortBy = 'order_count:DESC')
  {
    $this->search = trim((string) $search);
    $this->categoryId = ($categoryId !== '' && $categoryId !== null && is_numeric($categoryId)) ? (string) ((int) $categoryId) : '';
    $this->startDate = $start ?: null;
    $this->endDate = $end ?: null;
    $this->minOrders = ($minOrders !== '' && $minOrders !== null && is_numeric($minOrders)) ? (string) ((int) $minOrders) : '';
    $this->minSales = ($minSales !== '' && $minSales !== null && is_numeric($minSales)) ? (string) $minSales : '';

    $allowedSorts = [
      'order_count:DESC' => ['order_count', 'DESC'],
      'order_count:ASC'  => ['order_count', 'ASC'],
      'total_sales:DESC' => ['total_sales', 'DESC'],
      'total_sales:ASC'  => ['total_sales', 'ASC'],
    ];
    if (isset($allowedSorts[$sortBy])) {
      [$this->sortColumn, $this->sortDirection] = $allowedSorts[$sortBy];
    }

    $this->resetPage();
  }

  public function clearSearchFilter()
  {
    $this->search = '';
    $this->resetPage();
  }

  public function clearCategoryFilter()
  {
    $this->categoryId = '';
    $this->resetPage();
  }

  public function clearDateFilter()
  {
    $this->startDate = null;
    $this->endDate = null;
    $this->resetPage();
  }

  public function clearMinOrdersFilter()
  {
    $this->minOrders = '';
    $this->resetPage();
  }

  public function clearMinSalesFilter()
  {
    $this->minSales = '';
    $this->resetPage();
  }

  public function clearSortFilter()
  {
    $this->sortColumn = 'order_count';
    $this->sortDirection = 'DESC';
    $this->resetPage();
  }

  public function clearAllFilters()
  {
    $this->search = '';
    $this->categoryId = '';
    $this->startDate = null;
    $this->endDate = null;
    $this->minOrders = '';
    $this->minSales = '';
    $this->sortColumn = 'order_count';
    $this->sortDirection = 'DESC';
    $this->resetPage();
  }

  public function updateDateRange($start = null, $end = null)
  {
    parent::updateDateRange($start, $end);
    $this->resetPage();
  }

  public function exportToCSV($filtered = false)
  {
    return $this->exportCSVTrait($this->getQuery($filtered), $this->columnsWithAliases, $this->sortColumn, $this->sortDirection, $this->filename);
  }

  public function render()
  {
    $topSellingProducts = $this->getQuery(true)->paginate($this->perPage);
    $categories = $this->isDashboard
      ? ProductCategory::where('status', 1)->orderBy('title')->pluck('title', 'id')->toArray()
      : [];

    $serialNumber = ($topSellingProducts->currentPage() - 1) * $topSellingProducts->perPage() + 1;

    return view('livewire.reports.top-selling-products-table', [
      'products' => $topSellingProducts,
      'serialNumber' => $serialNumber,
      'categories' => $categories,
    ]);
  }
}
