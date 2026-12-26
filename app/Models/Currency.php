<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;

class Currency extends Model
{
  use SoftDeletes;
  protected $fillable = ['name', 'symbol', 'code', 'position', 'decimal_places', 'status', 'created_by', 'updated_by'];

  public function createdBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'created_by');
  }

  public function updatedBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'updated_by');
  }

  public static function store($request, $id = ''): JsonResponse
  {
    $update = self::updateOrCreate(
      ['id' => $id],
      [
        'name' => $request->currencyname,
        'symbol' => $request->currencysymbol,
        'code' => $request->currencycode,
        'position' => $request->currencyposition ?? 'Left',
        'decimal_places' => $request->decimal_places ?? 0,
        'status' => $request->status ?? 1,
        'updated_by' => user('admin')->id,
        'created_by' => $id ? self::find($id)->created_by : user('admin')->id
      ]
    );

    if ($update)
      return response()->json(['success' => true, 'message' => __('response.success' . ($id ? '.update' : '.create'), ['item' => 'Currency'])]);

    return response()->json(['success' => false, 'message' => __('response.error' . ($id ? '.update' : '.create'), ['item' => 'Currency'])]);
  }

  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $update = self::find($id);
    if (!$update)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Currency'])]);

    $update->status = $update->status == 1 ? 0 : 1;
    $update->save();

    return response()->json(['success' => true, 'message' => __('response.success.update', ['item' => 'Currency Status']), 'newStatus' => $update->status]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $remove = self::find($id);

    if (!$remove)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Currency'])]);

    $remove->delete();
    $remove->deleted_by = auth('admin')->id();
    $remove->save();

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Currency'])]);
  }

  public function scopeSearch($query, $search)
  {
    $term = trim((string) $search);
    if ($term === '') {
      return $query;
    }

    $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
    $like = '%' . $escaped . '%';
    $tokens = preg_split('/\s+/', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    return $query->where(function ($q) use ($term, $like, $tokens) {
      $q->where('currencies.name', 'like', $like)
        ->orWhere('currencies.code', 'like', $like)
        ->orWhere('currencies.symbol', 'like', $like)
        ->orWhere('currencies.position', 'like', $like);

      if (count($tokens) > 1) {
        $q->orWhere(function ($nameTokensQuery) use ($tokens) {
          foreach ($tokens as $token) {
            $tokenLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $token) . '%';
            $nameTokensQuery->where('currencies.name', 'like', $tokenLike);
          }
        });
      }

      if (ctype_digit($term)) {
        $q->orWhere('currencies.decimal_places', (int) $term);
      }

      if (strcasecmp($term, 'active') === 0) {
        $q->orWhere('currencies.status', 1);
      } elseif (strcasecmp($term, 'inactive') === 0) {
        $q->orWhere('currencies.status', 0);
      }

      $matchAdmin = function ($adminQuery) use ($like, $tokens) {
        $adminQuery->where('first_name', 'like', $like)
          ->orWhere('middle_name', 'like', $like)
          ->orWhere('last_name', 'like', $like);

        if (count($tokens) > 1) {
          $adminQuery->orWhere(function ($tokenGroup) use ($tokens) {
            foreach ($tokens as $token) {
              $tokenLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $token) . '%';
              $tokenGroup->where(function ($part) use ($tokenLike) {
                $part->where('first_name', 'like', $tokenLike)
                  ->orWhere('middle_name', 'like', $tokenLike)
                  ->orWhere('last_name', 'like', $tokenLike);
              });
            }
          });
        }
      };

      $q->orWhereHas('createdBy', $matchAdmin)
        ->orWhereHas('updatedBy', $matchAdmin);
    });
  }
}
