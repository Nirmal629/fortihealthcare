<?php

namespace App\Livewire\System;

use App\Livewire\BaseComponent;
use App\Models\PaymentSettings;
use Carbon\Carbon;

class PaymentsTable extends BaseComponent
{
  public $filename = '';

  protected array $sortableColumns = [
    'id',
    'gateway_name',
    'gateway_mode',
    'gateway_key',
    'status',
    'created_by',
    'updated_by',
    'created_at',
    'updated_at',
  ];

  public $columnsWithAliases = [
    'sl'              => 'Sl.',
    'gateway_name'    => 'Name',
    'gateway_mode'    => 'Mode',
    'gateway_key'     => 'Key',
    'gateway_secret'  => 'Secret',
    'status'          => 'Status',
    'created_by'      => 'Created By',
    'created_at'      => 'Created Date',
    'updated_by'      => 'Updated By',
    'updated_at'      => 'Updated Date',
  ];
  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'applyPaymentFilters' => 'applyPaymentFilters',
    ]);

    $this->sortColumn = 'gateway_name';
    $this->sortDirection = 'ASC';
  }

  public function updatingSearch()
  {
    $this->resetPage();
  }

  public function clearSearch()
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

  public function updateDateRange($start = null, $end = null)
  {
    parent::updateDateRange($start, $end);
    $this->resetPage();
  }

  public function applyPaymentFilters($search = '', $startDate = null, $endDate = null)
  {
    $this->search = trim((string) $search);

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

    $this->resetPage();
  }

  public function refresh()
  {
    $this->search = '';
    $this->startDate = null;
    $this->endDate = null;
    $this->sortColumn = 'gateway_name';
    $this->sortDirection = 'ASC';
    $this->resetPage();
    $this->dispatch('payments-table-refreshed');
  }

  public function getQuery($filtered = false)
  {
    $sortCol = in_array($this->sortColumn, $this->sortableColumns, true) ? $this->sortColumn : 'gateway_name';
    $sortDir = strtoupper((string) $this->sortDirection) === 'DESC' ? 'DESC' : 'ASC';

    $query = PaymentSettings::orderBy($sortCol, $sortDir);

    if ($filtered) {
      $searchTerm = trim((string) $this->search);

      $query->when($searchTerm !== '', function ($q) use ($searchTerm) {
        $q->search($searchTerm);
      })
        ->when($this->startDate && $this->endDate, function ($query) {
          $query->where(function ($q) {
            $q->whereBetween('created_at', [$this->startDate, $this->endDate])
              ->orWhereBetween('updated_at', [$this->startDate, $this->endDate]);
          });
        });
    }
    return $query;
  }

  public function exportToCSV($filtered = false)
  {
    $this->filename = 'Payment Options_export_' . now()->format('Ymd_His');

    return $this->exportCSVTrait($this->getQuery($filtered), $this->columnsWithAliases, $this->sortColumn, $this->sortDirection, $this->filename);
  }

  public function render()
  {
    $paymentGateways = $this->getQuery(true)->paginate($this->perPage);

    $serialNumber = ($paymentGateways->currentPage() - 1) * $paymentGateways->perPage() + 1;

    return view('livewire.system.payments-table', ['payment_gateways' => $paymentGateways, 'serialNumber' => $serialNumber]);
  }
}
