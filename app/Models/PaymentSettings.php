<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;

class PaymentSettings extends Model
{
  use SoftDeletes;
  protected $fillable = [
    'gateway_name',
    'gateway_key',
    'gateway_secret',
    'gateway_mode',
    'gateway_other',
    'status',
    'created_by',
    'updated_by',
  ];

  public function createdBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'created_by');
  }

  public function updatedBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'updated_by');
  }

  public static function store($data, int $id = 0): JsonResponse
  {
    $result = PaymentSettings::updateOrCreate(
      ['id' => $id],
      [
        'gateway_name' => $data->gatewayname,
        'gateway_key' => $data->gatewaykey,
        'gateway_secret' => $data->gatewaysecret,
        'gateway_mode' => $data->gatewaymode,
        'gateway_other' => $data->other_info,
        'status' => $data->status,
        'updated_by' => user('admin')->id,
        'created_by' => $id ? self::find($id)->created_by : user('admin')->id
      ]
    );

    if ($result)
      return response()->json(['success' => true, 'message' => __('response.success' . ($id ? '.update' : '.create'), ['item' => 'Payment Option'])]);

    return response()->json(['success' => false, 'message' => __('response.error' . ($id ? '.update' : '.create'), ['item' => 'Payment Option'])]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $data = self::find($id);
    if (!$data)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Payment Option'])]);

    $data->delete();
    $data->deleted_by = auth('admin')->id();
    $data->save();

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Payment Option'])]);
  }

  public static function toggleStatus(int $id = 0)
  {
    $update = self::find($id);
    if (!$update)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Payment Option'])]);

    $update->status = $update->status == 1 ? 0 : 1;
    $update->updated_by = auth('admin')->id();
    $update->save();

    return response()->json(['success' => true, 'message' => __('response.success.update', ['item' => 'Payment Option Status']), 'newStatus' => $update->status]);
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
      $q->where('payment_settings.gateway_name', 'like', $like)
        ->orWhere('payment_settings.gateway_key', 'like', $like)
        ->orWhere('payment_settings.gateway_mode', 'like', $like);

      if (count($tokens) > 1) {
        $q->orWhere(function ($nameTokensQuery) use ($tokens) {
          foreach ($tokens as $token) {
            $tokenLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $token) . '%';
            $nameTokensQuery->where('payment_settings.gateway_name', 'like', $tokenLike);
          }
        });
      }

      if (strcasecmp($term, 'active') === 0) {
        $q->orWhere('payment_settings.status', 1);
      } elseif (strcasecmp($term, 'inactive') === 0) {
        $q->orWhere('payment_settings.status', 0);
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
