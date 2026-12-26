<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\JsonResponse;

class Permission extends Model
{
  use SoftDeletes;
  protected $fillable = [
    'name',
    'slug',
    'description',
    'status',
    'created_by',
    'updated_by',
  ];

  public function roles()
  {
    return $this->belongsToMany(Roles::class, 'role_permissions', 'permission_id', 'role_id');
  }

  public function subModules()
  {
    return $this->belongsToMany(SubModule::class, 'submodule_permissions', 'permission_id', 'sub_module_id');
  }

  public function createdBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'created_by');
  }

  public function updatedBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'updated_by');
  }

  public static function store($request, int $id = 0): JsonResponse
  {
    Permission::updateOrCreate(['id' => $id], [
      'name' => $request->permissionname,
      'slug' => $request->permissionslug,
      'description' => $request->description,
      'status' => $request->status,
      'updated_by' => user('admin')->id,
      'created_by' => $id ? self::find($id)->created_by : user('admin')->id,
    ]);

    return response()->json([
      'success' => true,
      'message' => __('response.success.' . ($id ? 'update' : 'create'), ['item' => 'Permission']),
    ]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $permission = Permission::find($id);

    if (!$permission)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Permission'])]);

    $permission->delete();
    $permission->deleted_by = auth('admin')->id();
    $permission->save();


    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Permission'])]);
  }
  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $permission = Permission::find($id);

    if (!$permission)
      return response()->json(['status' => false, 'message' => __('response.not_found', ['item' => 'Permission'])], 404);

    $permission->status = !$permission->status;
    $permission->updated_by = auth('admin')->id();
    $permission->save();

    return response()->json(['success' => true, 'message' => __('response.success.update', ['item' => 'Permission Status']), 'newStatus' => $permission->status]);
  }

  public function scopeSearch($query, $value)
  {
    $term = trim((string) $value);
    if ($term === '') {
      return $query;
    }

    $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
    $like = '%' . $escaped . '%';
    $tokens = preg_split('/\s+/', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [];

    return $query->where(function ($q) use ($term, $like, $tokens) {
      $q->where('permissions.name', 'like', $like)
        ->orWhere('permissions.slug', 'like', $like);

      if (count($tokens) > 1) {
        $q->orWhere(function ($nameTokensQuery) use ($tokens) {
          foreach ($tokens as $token) {
            $tokenLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $token) . '%';
            $nameTokensQuery->where('permissions.name', 'like', $tokenLike);
          }
        });
      }

      if (strcasecmp($term, 'active') === 0) {
        $q->orWhere('permissions.status', 1);
      } elseif (strcasecmp($term, 'inactive') === 0) {
        $q->orWhere('permissions.status', 0);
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
