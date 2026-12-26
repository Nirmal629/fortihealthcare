<?php

namespace App\Livewire\OrderManage;

use App\Livewire\BaseComponent;
use App\Models\Cart;
use Vinkla\Hashids\Facades\Hashids;

class CartTable extends BaseComponent
{
  public $filename = '';
  public $userId;

  public $columnsWithAliases = [
    'sl'                        => 'Sl.',
    'userDetails->full_name'    => 'Customer Name',
    'userDetails->email'        => 'Email',
    'productVariant->name'      => 'Product Name',
    'quantity'                  => 'Quantity',
    'created_at'                => 'Added On',
  ];

  public function __construct()
  {
    $this->listeners = array_merge($this->listeners, [
      'moduleChangedComponent' => 'moduleChanged',
    ]);

    $this->sortColumn = 'created_at';
    $this->sortDirection = 'DESC';
  }

  public function moduleChanged($userId = null)
  {
    $this->userId = $userId ? (Hashids::decode((string) $userId)[0] ?? null) : null;
    $this->resetPage();
  }

  public function getQuery($filtered = false)
  {
    $sortColumnMap = [
      'userDetails->first_name' => 'users.first_name',
      'userDetails->email'      => 'users.email',
    ];
    $allowedDirectSorts = ['carts.created_at', 'carts.updated_at', 'created_at', 'updated_at'];

    $isUserSort = array_key_exists($this->sortColumn, $sortColumnMap);
    if ($isUserSort) {
      $sortColumn = $sortColumnMap[$this->sortColumn];
    } elseif (in_array($this->sortColumn, $allowedDirectSorts, true)) {
      $sortColumn = str_starts_with($this->sortColumn, 'carts.') ? $this->sortColumn : 'carts.' . $this->sortColumn;
    } else {
      $sortColumn = 'carts.created_at';
    }
    $sortDirection = strtoupper((string) $this->sortDirection) === 'ASC' ? 'ASC' : 'DESC';

    $query = Cart::query()
      ->with([
        'userDetails:id,first_name,middle_name,last_name,email',
        'productVariant:id,name',
        'productVariant.images.gallery:id,file_name',
      ])
      ->where('carts.is_saved_for_later', 0)
      ->where('carts.status', 0)
      ->when($isUserSort, function ($query) {
        $query->leftJoin('users', 'carts.user_id', '=', 'users.id')
          ->select('carts.*');
      });

    if ($this->userId) {
      $query->where('carts.user_id', $this->userId);
    }

    if ($filtered) {
      $query->search($this->search)
        ->when($this->startDate && $this->endDate, function ($query) {
          $query->where(function ($q) {
            $q->whereBetween('carts.created_at', [$this->startDate, $this->endDate])
              ->orWhereBetween('carts.updated_at', [$this->startDate, $this->endDate]);
          });
        });
    }

    return $query->orderBy($sortColumn, $sortDirection);
  }

  public function exportToCSV($filtered = false)
  {
    return $this->exportCSVTrait($this->getQuery($filtered), $this->columnsWithAliases, $this->sortColumn, $this->sortDirection, $this->filename);
  }

  public function render()
  {
    $carts = $this->getQuery(true)->paginate($this->perPage);
    // $customers = Cart::where('is_saved_for_later', 1)->groupBy('user_id')->get();
    $serialNumber = ($carts->currentPage() - 1) * $carts->perPage() + 1;
    return view('livewire.order-manage.cart-table', ['carts' => $carts, 'serialNumber' => $serialNumber]);
  }
}
