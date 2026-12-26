<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Module extends Model
{
  use SoftDeletes;
  protected $fillable = [
    'name',
    'icon',
    'sequence',
    'description',
    'status',
    'created_by',
    'updated_by',
  ];

  /**
   * Gets all submodules belonging to this module ordered by sequence.
   *
   * @return HasMany
   */
  public function subModules(): HasMany
  {
    return $this->hasMany(SubModule::class)->orderBy('sequence');
  }

  public function createdBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'created_by');
  }

  public function updatedBy(): BelongsTo
  {
    return $this->belongsTo(Admin::class, 'updated_by');
  }

  /**
   * @param $request
   * @return JsonResponse
   *
   */
  public static function store($request, $id = ''): JsonResponse
  {
    $update = Module::updateOrCreate(['id' => $id], [
      'name' => $request->modulename,
      'icon' => $request->moduleicon,
      'sequence' => $request->modulesequence,
      'description' => $request->description,
      'status' => $request->status,
      'updated_by' => user('admin')->id,
      'created_by' => $id ? self::find($id)->created_by : user('admin')->id,
    ]);

    if ($update)
      return response()->json(['success' => true, 'message' => __('response.success' . ($id ? '.update' : '.create'), ['item' => 'Module'])]);

    return response()->json(['success' => false, 'message' => __('response.error' . ($id ? '.update' : '.create'), ['item' => 'Module'])]);
  }

  public static function remove(int $id = 0): JsonResponse
  {
    $module = Module::find($id);
    if (!$module)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Module'])]);

    $submodule = SubModule::where('module_id', $id)->first();
    if ($submodule)
      return response()->json(['success' => false, 'message' => __('response.error.has_associated', ['item1' => 'Module', 'item2' => 'Sub Module'])]);

    $module->delete();

    $module->deleted_by = auth('admin')->id();
    $module->save();

    return response()->json(['success' => true, 'message' => __('response.success.delete', ['item' => 'Module'])]);
  }


  public static function toggleStatus(int $id = 0): JsonResponse
  {
    $module = Module::find($id);
    if (!$module)
      return response()->json(['success' => false, 'message' => __('response.not_found', ['item' => 'Module'])]);

    $module->status = $module->status ? 0 : 1;
    $module->updated_by = auth('admin')->id();
    $module->save();

    return response()->json(['success' => true, 'message' => __('response.success.update', ['item' => 'Module Status']), 'newStatus' => $module->status]);
  }

  /**
   * Retrieves all modules with their respective submodules and permissions.
   *
   * @return Collection The collection of modules with their respective submodules and permissions.
   */
  public static function getModulesWithSubModulesAndPermissions(): Collection
  {
    $modules = self::with(['submodules.permissions' => function ($query) {
      $query->select('permissions.id', 'permissions.name');
    }])->orderBy('sequence')->get();

    return $modules->map(function ($module) {
      return ['id' => $module->id, 'name' => $module->name, 'icon' => $module->icon, 'sequence' => $module->sequence, 'submodules' => $module->subModules->map(function ($subModule) {
        return ['id' => $subModule->id, 'name' => $subModule->name, 'sequence' => $subModule->sequence, 'permissions' => $subModule->permissions->map(function ($permission) {
          return ['id' => $permission->id, 'name' => $permission->name,];
        })->toArray(),];
      })->toArray(),];
    });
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
      $q->where('modules.name', 'like', $like);

      if (count($tokens) > 1) {
        $q->orWhere(function ($nameTokensQuery) use ($tokens) {
          foreach ($tokens as $token) {
            $tokenLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $token) . '%';
            $nameTokensQuery->where('modules.name', 'like', $tokenLike);
          }
        });
      }

      if (ctype_digit($term)) {
        $q->orWhere('modules.sequence', (int) $term);
      }

      if (strcasecmp($term, 'active') === 0) {
        $q->orWhere('modules.status', 1);
      } elseif (strcasecmp($term, 'inactive') === 0) {
        $q->orWhere('modules.status', 0);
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
