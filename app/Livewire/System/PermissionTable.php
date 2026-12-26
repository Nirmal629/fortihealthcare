<?php

namespace App\Livewire\System;

use App\Livewire\BaseComponent;
use App\Models\Module;
use App\Models\Permission;
use Carbon\Carbon;
use Vinkla\Hashids\Facades\Hashids;

class PermissionTable extends BaseComponent
{
  public $filename = '';
  public $moduleID;
  public $usedSlugs = [];
  public $defaultSlugs = ['view', 'create', 'edit', 'delete', 'export', 'import'];
  public $checkBoxFlag = false;

  protected array $sortableColumns = [
    'id',
    'name',
    'slug',
    'status',
    'created_by',
    'updated_by',
    'created_at',
    'updated_at',
  ];

  public $columnsWithAliases = [
    'sl'          => 'Sl.',
    'name'        => 'Name',
    'slug'        => 'Slug',
    'status'      => 'Status',
    'created_by'  => 'Created By',
    'created_at'  => 'Created Date',
    'updated_by'  => 'Updated By',
    'updated_at'  => 'Updated Date',
  ];

  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'applyPermissionFilters' => 'applyPermissionFilters',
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

  public function clearModuleFilter()
  {
    $this->moduleID = null;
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

  public function applyPermissionFilters($search = '', $moduleId = '', $startDate = null, $endDate = null)
  {
    $this->search = trim((string) $search);
    $this->moduleID = !empty($moduleId) ? (Hashids::decode((string) $moduleId)[0] ?? null) : null;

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
    $this->moduleID = null;
    $this->startDate = null;
    $this->endDate = null;
    $this->sortColumn = 'id';
    $this->sortDirection = 'ASC';
    $this->resetPage();
    $this->dispatch('permissions-table-refreshed');
  }

  public function getQuery($filtered = false)
  {
    $sortCol = in_array($this->sortColumn, $this->sortableColumns, true) ? $this->sortColumn : 'id';
    $sortDir = strtoupper((string) $this->sortDirection) === 'DESC' ? 'DESC' : 'ASC';

    $query = Permission::orderBy($sortCol, $sortDir);
    $slugs = Permission::pluck('slug')->toArray();

    $this->checkBoxFlag = count($this->defaultSlugs) !== count($slugs);

    if ($filtered) {
      $searchTerm = trim((string) $this->search);

      $query->when(!empty($this->moduleID), function ($q) {
        $q->whereHas('subModules', function ($subQuery) {
          $subQuery->where('module_id', $this->moduleID);
        });
      })
        ->when($searchTerm !== '', function ($q) use ($searchTerm) {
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
    $modules = Module::where(function ($query) {
      $query->where('status', 1)
        ->orWhereHas('subModules');
    })->orderBy('sequence', 'ASC')->get();

    $Permissions = $this->getQuery(true)->paginate($this->perPage);

    $serialNumber = ($Permissions->currentPage() - 1) * $Permissions->perPage() + 1;

    return view('livewire.system.permission-table', [
      'permissions' => $Permissions,
      'serialNumber' => $serialNumber,
      'checkBoxFlag' => $this->checkBoxFlag,
      'modules' => $modules,
    ]);
  }
}
