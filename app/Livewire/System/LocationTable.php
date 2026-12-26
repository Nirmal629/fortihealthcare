<?php

namespace App\Livewire\System;

use App\Livewire\BaseComponent;
use App\Models\Country;
use App\Models\State;
use Carbon\Carbon;
use Vinkla\Hashids\Facades\Hashids;

class LocationTable extends BaseComponent
{
  public $countryID = '';
  public $filename = '';

  protected array $sortableColumns = [
    'id',
    'country_id',
    'name',
    'status',
    'created_by',
    'updated_by',
    'created_at',
    'updated_at',
  ];

  public $columnsWithAliases = [
    'sl'              => 'Sl.',
    'country->name'   => 'Country',
    'country->code'   => 'Country Code',
    'name'            => 'State Name',
    'created_by'      => 'Created By',
    'created_at'      => 'Created Date',
    'updated_by'      => 'Updated By',
    'updated_at'      => 'Updated Date',
  ];

  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'countryChangedComponent' => 'countryChanged',
      'applyLocationFilters' => 'applyLocationFilters',
    ]);

    $this->sortColumn = 'country_id';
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

  public function clearCountryFilter()
  {
    $this->countryID = '';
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

  public function countryChanged($countryId = '')
  {
    $this->countryID = !empty($countryId) ? (Hashids::decode((string) $countryId)[0] ?? '') : '';
    $this->resetPage();
  }

  public function applyLocationFilters($search = '', $countryId = '', $startDate = null, $endDate = null)
  {
    $this->search = trim((string) $search);
    $this->countryID = !empty($countryId) ? (Hashids::decode((string) $countryId)[0] ?? '') : '';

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
    $this->countryID = '';
    $this->startDate = null;
    $this->endDate = null;
    $this->sortColumn = 'country_id';
    $this->sortDirection = 'ASC';
    $this->resetPage();
    $this->dispatch('locations-table-refreshed');
  }

  public function getQuery($filtered = false)
  {
    $sortCol = in_array($this->sortColumn, $this->sortableColumns, true) ? $this->sortColumn : 'country_id';
    $sortDir = strtoupper((string) $this->sortDirection) === 'DESC' ? 'DESC' : 'ASC';

    $query = State::with('country')->orderBy($sortCol, $sortDir);

    if (!empty($this->countryID)) {
      $query->where('country_id', $this->countryID);
    }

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
    $Countries = Country::orderBy('name', 'ASC')->get();

    $locations = $this->getQuery(true)->paginate($this->perPage);

    $serialNumber = ($locations->currentPage() - 1) * $locations->perPage() + 1;

    return view('livewire.system.location-table', ['locations' => $locations, 'serialNumber' => $serialNumber, 'countries' => $Countries]);
  }
}
