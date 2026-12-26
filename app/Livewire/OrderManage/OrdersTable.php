<?php

namespace App\Livewire\OrderManage;

use App\Enums\OrderStatus;
use App\Livewire\BaseComponent;
use App\Models\Order;
use Carbon\Carbon;
use Vinkla\Hashids\Facades\Hashids;

class OrdersTable extends BaseComponent
{
  public $filename = '';

  // public $paymentMethods = ['COD', 'Online'];
  public $orderStatus = ['Awaiting Confirmation', 'Confirmed', 'Cancellation Initiated', 'Cancelled', 'Shipped', 'Delivered', 'Return Accepted', 'Refund Done'];
  public $statusColor = ['bg-danger', 'bg-success', 'bg-danger', 'bg-danger', 'bg-success', 'bg-success', 'bg-warning', 'bg-primary'];

  public $columnsWithAliases = [
    'sl'                      => 'Sl.',
    'created_at'                    => 'Purchase Date',
    'order_number'            => 'Order Number',
    'order_status_text'       => 'Status',
    'net_total'               => 'Amount',
    'user->name'              => 'Customer',
    'user->email'             => 'Email',
    'payment_method_display'  => 'Payment Method',

  ];

  public $status = null;
  public $isDashboard = false;

  public function mount($isDashboard = false)
  {
    $this->isDashboard = (bool) $isDashboard;
  }

  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'updateValue' => 'setValues',
      'applyOrderSummaryFilters' => 'applyOrderSummaryFilters',
    ]);
    $this->sortColumn = 'created_at';
    $this->sortDirection = 'DESC';
  }

  public function updateDateRange($start = null, $end = null)
  {
    parent::updateDateRange($start, $end);
    $this->resetPage();
  }

  public function setValues($status = null)
  {
    $this->status = ($status !== null && $status !== '')
      ? (Hashids::decode((string) $status)[0] ?? null)
      : null;
    $this->resetPage();
  }

  public function applyOrderSummaryFilters($status = null, $startDate = null, $endDate = null, $search = '', $sortBy = 'created_at:DESC')
  {
    $this->search = trim((string) $search);
    $this->status = ($status !== null && $status !== '')
      ? (Hashids::decode((string) $status)[0] ?? null)
      : null;

    if (!empty($startDate) && !empty($endDate)) {
      try {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        if ($start->gt($end)) {
          [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }
        $this->startDate = $start->format('Y-m-d H:i:s');
        $this->endDate = $end->format('Y-m-d H:i:s');
      } catch (\Throwable $e) {
        $this->startDate = null;
        $this->endDate = null;
      }
    } else {
      $this->startDate = null;
      $this->endDate = null;
    }

    $allowedSorts = [
      'created_at:DESC'   => ['created_at', 'DESC'],
      'created_at:ASC'    => ['created_at', 'ASC'],
      'net_total:DESC'    => ['net_total', 'DESC'],
      'net_total:ASC'     => ['net_total', 'ASC'],
      'order_number:DESC' => ['order_number', 'DESC'],
      'order_number:ASC'  => ['order_number', 'ASC'],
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
    $this->status = null;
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
    $this->sortColumn = 'created_at';
    $this->sortDirection = 'DESC';
    $this->resetPage();
  }

  public function clearAllFilters()
  {
    $this->search = '';
    $this->status = null;
    $this->startDate = null;
    $this->endDate = null;
    $this->sortColumn = 'created_at';
    $this->sortDirection = 'DESC';
    $this->resetPage();
  }

  public function refresh()
  {
    parent::refresh();
    $this->status = null;
  }

  public function getQuery($filtered = false)
  {
    $query = Order::with(['user', 'orderProducts.variant']);
    if ($filtered) {
      $query->search($this->search)
        ->when($this->startDate && $this->endDate, function ($query) {
          $start = Carbon::parse($this->startDate)->startOfDay()->format('Y-m-d H:i:s');
          $end = Carbon::parse($this->endDate)->endOfDay()->format('Y-m-d H:i:s');
          $query->whereBetween('created_at', [$start, $end]);
        })
        ->when($this->status !== null && $this->status !== '', function ($query) {
          $query->where('order_status', (int) $this->status);
        });
    }
    return $query->orderBy($this->sortColumn, $this->sortDirection);
  }

  public function exportToCSV($filtered = false)
  {
    return $this->exportCSVTrait($this->getQuery($filtered), $this->columnsWithAliases, $this->sortColumn, $this->sortDirection, $this->filename);
  }

  public function render()
  {
    $orders = $this->getQuery(true)->paginate($this->perPage);
    $serialNumber = ($orders->currentPage() - 1) * $orders->perPage() + 1;

    return view('livewire.order-manage.orders-table', ['orders' => $orders, 'serialNumber' => $serialNumber, 'orderStatus' => OrderStatus::labels()]);
  }
}
