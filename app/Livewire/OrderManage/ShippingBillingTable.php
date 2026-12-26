<?php

namespace App\Livewire\OrderManage;

use App\Livewire\BaseComponent;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class ShippingBillingTable extends BaseComponent
{
  public $filename = '';
  public $isDashboard = false;
  public $status = '';

  public function mount($isDashboard = false)
  {
    $this->isDashboard = (bool) $isDashboard;
  }

  public $orderStatus = ['Awaiting Confirmation', 'Confirmed', 'Cancellation Initiated', 'Cancelled', 'Shipped', 'Delivered', 'Return Accepted', 'Refund Done'];
  public $statusColor = ['bg-danger', 'bg-success', 'bg-danger', 'bg-danger', 'bg-success', 'bg-success', 'bg-warning', 'bg-primary'];

  public $columnsWithAliases = [
    'sl'                  => 'Sl.',
    'customer_name'       => 'Customer Name',
    'order_number'        => 'Order Number',
    'order_status_text'   => 'Status',
    'created_at'          => 'Delivery Date',
    'shipping_address'    => 'Shipping Address',
  ];

  public function __construct()
  {
    $this->sortColumn = 'order_number';
    $this->sortDirection = 'DESC';
  }

  public function getQuery($filtered = false)
  {
    $query = Order::select(
      'orders.*',
      DB::raw("TRIM(CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.middle_name, ''), ' ', COALESCE(users.last_name, ''))) as customer_name")
    )
      ->leftJoin('users', 'orders.user_id', '=', 'users.id')
      ->orderBy($this->sortColumn, $this->sortDirection);

    if ($filtered) {
      $query->search($this->search)
        ->when($this->status !== '' && $this->status !== null && is_numeric($this->status), function ($q) {
          $q->where('orders.order_status', (int) $this->status);
        })
        ->when($this->startDate && $this->endDate, function ($query) {
          $query->where(function ($q) {
            $q->whereBetween('orders.created_at', [$this->startDate, $this->endDate])
              ->orWhereBetween('orders.updated_at', [$this->startDate, $this->endDate]);
          });
        });
    }
    return $query;
  }

  public function applyModalFilters($search = '', $status = '', $start = null, $end = null, $sortBy = 'order_number:DESC')
  {
    $this->search = trim((string) $search);
    $this->status = ($status !== '' && $status !== null && is_numeric($status)) ? (string) ((int) $status) : '';
    $this->startDate = $start ?: null;
    $this->endDate = $end ?: null;

    $allowedSorts = [
      'order_number:DESC'  => ['order_number', 'DESC'],
      'order_number:ASC'   => ['order_number', 'ASC'],
      'created_at:DESC'    => ['created_at', 'DESC'],
      'created_at:ASC'     => ['created_at', 'ASC'],
      'customer_name:ASC'  => ['customer_name', 'ASC'],
      'customer_name:DESC' => ['customer_name', 'DESC'],
      'order_status:ASC'   => ['order_status', 'ASC'],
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

  public function clearStatusFilter()
  {
    $this->status = '';
    $this->resetPage();
  }

  public function clearDateFilter()
  {
    $this->startDate = null;
    $this->endDate = null;
    $this->resetPage();
  }

  public function clearSortFilter()
  {
    $this->sortColumn = 'order_number';
    $this->sortDirection = 'DESC';
    $this->resetPage();
  }

  public function clearAllFilters()
  {
    $this->search = '';
    $this->status = '';
    $this->startDate = null;
    $this->endDate = null;
    $this->sortColumn = 'order_number';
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
    $orders = $this->getQuery(true)->paginate($this->perPage);
    $serialNumber = ($orders->currentPage() - 1) * $orders->perPage() + 1;

    return view('livewire.order-manage.shipping-billing-table', ['orders' => $orders, 'serialNumber' => $serialNumber]);
  }
}
