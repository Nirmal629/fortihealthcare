<?php

namespace App\Livewire\System;

use App\Livewire\BaseComponent;
use App\Models\Module;
use Carbon\Carbon;

class ModuleTable extends BaseComponent // For Pagination and Export CSV
{
  public $filename = '';

  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'applyModuleFilters' => 'applyModuleFilters',
    ]);
  }

  public $columnsWithAliases = [
    'sl'          => 'Sl.',
    'name'        => 'Module Name',
    'sequence'    => 'Sequence',
    'status'      => 'Status',
    'created_by'  => 'Created By',
    'created_at'  => 'Created Date',
    'updated_by'  => 'Updated By',
    'updated_at'  => 'Updated Date',
  ];

  protected array $sortableColumns = [
    'name',
    'sequence',
    'status',
    'created_by',
    'updated_by',
    'created_at',
    'updated_at',
  ];

  public function mount()
  {
    $this->sortColumn = 'sequence';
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

  public function applyModuleFilters($search = '', $startDate = null, $endDate = null)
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
    $this->sortColumn = 'sequence';
    $this->sortDirection = 'ASC';
    $this->resetPage();
    $this->dispatch('modules-table-refreshed');
  }

  public function updateDateRange($start = null, $end = null)
  {
    parent::updateDateRange($start, $end);
    $this->resetPage();
  }

  public function getQuery($filtered = false)
  {
    $sortCol = in_array($this->sortColumn, $this->sortableColumns, true) ? $this->sortColumn : 'sequence';
    $sortDir = strtoupper((string) $this->sortDirection) === 'DESC' ? 'DESC' : 'ASC';

    $query = Module::orderBy($sortCol, $sortDir);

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
    return $this->exportCSVTrait($this->getQuery($filtered), $this->columnsWithAliases, $this->sortColumn, $this->sortDirection, $this->filename);
  }


  public function render()
  {
    $Modules = $this->getQuery(true)->paginate($this->perPage);

    $serialNumber = ($Modules->currentPage() - 1) * $Modules->perPage() + 1;

    return view('livewire.system.module-table', ['modules' => $Modules, 'serialNumber' => $serialNumber]);
  }
}
