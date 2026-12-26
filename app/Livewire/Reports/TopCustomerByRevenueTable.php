<?php

namespace App\Livewire\Reports;

use App\Models\Order;
use App\Models\User;
use App\Livewire\BaseComponent;

class TopCustomerByRevenueTable extends BaseComponent
{

  public $filename = 'top-customers-by-revenue';
  public $isDashboard = false;
  public $minAmount = '';
  public $minOrders = '';

  public function mount($isDashboard = false)
  {
    $this->isDashboard = (bool) $isDashboard;
  }

  public $columnsWithAliases = [
    'sl' => 'Sl.',
    'user_name' => 'Customer Name',
    'total_order_amount' => 'Total Order Amount',
    'order_count' => 'Total Order Count',
  ];
  public function __construct()
  {
    $this->sortColumn = 'total_order_amount';
    $this->sortDirection = 'DESC';
  }

  public function getQuery($filtered = false)
  {
    $query = Order::select('user_id')
      ->selectRaw('COUNT(*) as order_count')
      ->selectRaw('SUM(net_total) as total_order_amount')
      // ->where('order_status', 5) // Only delivered orders
      ->groupBy('user_id')
      ->join('users', 'orders.user_id', '=', 'users.id')
      ->selectRaw("TRIM(CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.middle_name, ''), ' ', COALESCE(users.last_name, ''))) as user_name")
      ->orderBy($this->sortColumn, $this->sortDirection);

    if ($filtered) {
      $query->when($this->search, function ($q) {
        $q->whereRaw("TRIM(CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.middle_name, ''), ' ', COALESCE(users.last_name, ''))) LIKE ?", '%' . $this->search . '%');
      })->when($this->startDate && $this->endDate, function ($q) {
        $q->whereBetween('orders.created_at', [$this->startDate, $this->endDate]);
      })->when($this->minAmount !== '' && $this->minAmount !== null && is_numeric($this->minAmount), function ($q) {
        $q->havingRaw('SUM(net_total) >= ?', [(float) $this->minAmount]);
      })->when($this->minOrders !== '' && $this->minOrders !== null && is_numeric($this->minOrders), function ($q) {
        $q->havingRaw('COUNT(*) >= ?', [(int) $this->minOrders]);
      });
    }

    return $query;
  }

  public function applyModalFilters($search = '', $start = null, $end = null, $minAmount = '', $minOrders = '', $sortBy = 'total_order_amount:DESC')
  {
    $this->search = trim((string) $search);
    $this->startDate = $start ?: null;
    $this->endDate = $end ?: null;
    $this->minAmount = ($minAmount !== '' && $minAmount !== null && is_numeric($minAmount)) ? (string) $minAmount : '';
    $this->minOrders = ($minOrders !== '' && $minOrders !== null && is_numeric($minOrders)) ? (string) ((int) $minOrders) : '';

    $allowedSorts = [
      'total_order_amount:DESC' => ['total_order_amount', 'DESC'],
      'total_order_amount:ASC'  => ['total_order_amount', 'ASC'],
      'order_count:DESC'        => ['order_count', 'DESC'],
      'order_count:ASC'         => ['order_count', 'ASC'],
      'user_name:ASC'           => ['user_name', 'ASC'],
      'user_name:DESC'          => ['user_name', 'DESC'],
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

  public function clearDateFilter()
  {
    $this->startDate = null;
    $this->endDate = null;
    $this->resetPage();
  }

  public function clearMinAmountFilter()
  {
    $this->minAmount = '';
    $this->resetPage();
  }

  public function clearMinOrdersFilter()
  {
    $this->minOrders = '';
    $this->resetPage();
  }

  public function clearSortFilter()
  {
    $this->sortColumn = 'total_order_amount';
    $this->sortDirection = 'DESC';
    $this->resetPage();
  }

  public function clearAllFilters()
  {
    $this->search = '';
    $this->startDate = null;
    $this->endDate = null;
    $this->minAmount = '';
    $this->minOrders = '';
    $this->sortColumn = 'total_order_amount';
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
    $topCustomers = $this->getQuery(true)->paginate($this->perPage);
    $serialNumber = ($topCustomers->currentPage() - 1) * $topCustomers->perPage() + 1;

    return view('livewire.reports.top-customer-by-revenue-table', [
      'customers' => $topCustomers,
      'serialNumber' => $serialNumber
    ]);
  }
}
