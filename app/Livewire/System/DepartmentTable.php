<?php

namespace App\Livewire\System;

use App\Livewire\BaseComponent;
use App\Models\Department;
use Carbon\Carbon;

class DepartmentTable extends BaseComponent
{
  public $filename = '';

  protected array $sortableColumns = [
    'id',
    'name',
    'status',
    'created_by',
    'updated_by',
    'created_at',
    'updated_at',
  ];

  public $columnsWithAliases = [
    'sl'          => 'Sl.',
    'name'        => 'Name',
    'status'      => 'Status',
    'created_by'  => 'Created By',
    'created_at'  => 'Created Date',
    'updated_by'  => 'Updated By',
    'updated_at'  => 'Updated Date',
  ];

  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'applyDepartmentFilters' => 'applyDepartmentFilters',
    ]);

    $this->sortColumn = 'id';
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

  public function applyDepartmentFilters($search = '', $startDate = null, $endDate = null)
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
    $this->sortColumn = 'id';
    $this->sortDirection = 'ASC';
    $this->resetPage();
    $this->dispatch('departments-table-refreshed');
  }

  public function getQuery($filtered = false)
  {
    $sortCol = in_array($this->sortColumn, $this->sortableColumns, true) ? $this->sortColumn : 'id';
    $sortDir = strtoupper((string) $this->sortDirection) === 'DESC' ? 'DESC' : 'ASC';

    $query = Department::orderBy($sortCol, $sortDir);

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
    $Departments = $this->getQuery(true)->paginate($this->perPage);

    $serialNumber = ($Departments->currentPage() - 1) * $Departments->perPage() + 1;

    return view('livewire.system.department-table', ['departments' => $Departments, 'serialNumber' => $serialNumber]);
  }
}
