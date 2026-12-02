<div>
  <div class="d-flex filter-small justify-content-between align-items-center modules-table-toolbar">
    <div class="modules-filter-left">
      <?php echo $__env->make('livewire.includes.datatable-search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

      <div class="d-flex">
        <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
          <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
          <span class=""></span>
        </div>
      </div>
    </div>

    <div class="modules-filter-right">
      <button id="deleteBtn" class="btn btn-sm btn-danger rounded-3" style="display: none;">
        <i class="ri-delete-bin-line me-1"></i> Delete Selected
      </button>

      <!--[if BLOCK]><![endif]--><?php if(hasUserPermission('admin.permissions.create')): ?>
        <a href="<?php echo e(route('admin.permissions.create')); ?>" id="addBtn" class="modern-btn-primary">
          <i class="ri-add-line"></i> Add New
        </a>
      <?php else: ?>
        <a href="javascript:void(0);" class="modern-btn-primary disabled-link" id="addBtn">
          <i class="ri-add-line"></i> Add New
        </a>
      <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

      <button type="button" class="modern-btn-outline" id="refresh" title="Refresh" wire:ignore>
        <i class="ri-refresh-line"></i>
      </button>

      <div class="dropdown modules-more-dropdown" wire:ignore>
        <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
          data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
          <i class="mdi mdi-dots-vertical"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
          <!--[if BLOCK]><![endif]--><?php if(hasUserPermission('admin.permissions.export')): ?>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportPermissionsCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportPermissionsCSV(false)">
              Export All to CSV
            </a>
          <?php else: ?>
            <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
            <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </div>
      </div>
    </div>
  </div>
  <div class="alert alert-danger mb-2">
    <h5 class="text-danger text-center m-0">Modifying any <u>Permission Slug</u> will affect system. Proceed with caution
    </h5>
  </div>

  <div class="table-responsive">
    <table class="table table-centered mb-0">
      <thead>
        <tr>
          <th class="sl-col">
            <div class="form-check">
              <input type="checkbox" class="form-check-input <?php echo e($checkBoxFlag ? '' : 'disabled-link'); ?>"
                id="<?php echo e($checkBoxFlag ? 'maincheck' : ''); ?>">
              <label class="form-check-label" for="customCheck1"></label>
            </div>
          </th>
          <th class="">Sl.</th>
          <th class="">Action</th>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'name',
              'displayName' => 'Name',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'slug',
              'displayName' => 'Slug',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'created_by',
              'displayName' => 'Created By',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'updated_by',
              'displayName' => 'Updated By',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </tr>
      </thead>
      <tbody>
        <!--[if BLOCK]><![endif]--><?php if(count($permissions) > 0): ?>
          <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $hashedID = Hashids::encode($permission->id);
              $canDelete = !in_array($permission->slug, $defaultSlugs);
              $canEdit = !in_array($permission->slug, $defaultSlugs);
            ?>
            <tr id="row_<?php echo e($hashedID); ?>">
              <td>
                <input type="checkbox" class="form-check-input <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                  <?php echo $canDelete ? 'id="check_' . $hashedID . '"' : ''; ?>>
                <label class="form-check-label"></label>
              </td>
              <td class=""><?php echo e($serialNumber++); ?></td>
              <td class="table-action ">
                <div class="d-flex">
                  <a href="<?php echo e($canEdit ? route('admin.permissions.edit', $hashedID) : 'javascript:void(0);'); ?>"
                    class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                  <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                    title="Remove" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                    <i class="ri-delete-bin-line"></i>
                  </a>
                </div>
              </td>
              <td class=""> <?php echo e($permission->name); ?> </td>

              <td class=""><?php echo e($permission->slug); ?></td>
              <td class="">
                <span class="badge badge-<?php echo e($permission->status ? 'success' : 'danger'); ?>-lighten"
                  title="<?php echo e($permission->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                  role="button" tabindex="0" onclick="changeStatus('<?php echo e($hashedID); ?>')">
                  <?php echo e($permission->status ? 'Active' : 'Inactive'); ?>

                </span>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src=<?php echo e(userImageById('admin', $permission->created_by)['thumbnail']); ?> alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    <?php echo e($permission->created_by ? userNameById('admin', $permission->created_by) : 'N/A'); ?>

                    <span><?php echo e(convertDateTimeHours($permission->created_at)); ?></span>
                  </div>
                </div>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src=<?php echo e(userImageById('admin', $permission->updated_by)['thumbnail']); ?> alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    <?php echo e($permission->updated_by ? userNameById('admin', $permission->updated_by) : 'N/A'); ?>

                    <span><?php echo e(convertDateTimeHours($permission->updated_at)); ?></span>
                  </div>
                </div>
              </td>

            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        <?php else: ?>
          <tr>
            <td colspan="8" class="">
              <div role="alert" class="alert alert-danger text-center text-danger">
                No Permissions Found
              </div>
            </td>
          </tr>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
      </tbody>
    </table>
  </div>
  <div class="order-summary-table-footer">
    <div class="rows-per-page-wrap">
      <span>Rows per page</span>
      <select class="form-select rows-per-page-select w-auto" wire:model.live.delay="perPage">
        <option value="10">10</option>
        <option value="20">20</option>
        <option value="50">50</option>
        <option value="100">100</option>
      </select>
    </div>
    <div class="order-summary-pagination-wrap">
      <!--[if BLOCK]><![endif]--><?php if($permissions->total() > 0): ?>
        <?php echo e($permissions->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page'])); ?>

      <?php else: ?>
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function exportPermissionsCSV(filtered = false) {
      var exportUrl = "<?php echo e(route('admin.permissions.export')); ?>";
      $.ajax({
        url: exportUrl,
        method: "GET",
        data: {
          _token: "<?php echo e(csrf_token()); ?>"
        },
        success: function() {
          var btn = document.getElementById('modulesMoreActions');
          var rootEl = btn ? btn.closest('[wire\\:id]') : null;
          if (rootEl && window.Livewire && typeof window.Livewire.find === 'function') {
            var component = window.Livewire.find(rootEl.getAttribute('wire:id'));
            if (component) {
              component.call('exportToCSV', filtered);
              return;
            }
          }
          if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            window.Livewire.dispatch('exportCSVComponent', [filtered]);
          }
        },
        error: function(err) {
          if (403 === err.status) {
            swalNotify("Error!", "You do not have permission to export this data.", "error");
          }
        }
      });
    }

    function changeStatus(id) {
      url = `<?php echo e(route('admin.permissions.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `<?php echo e(route('admin.permissions.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.permissions.delete.multiple')); ?>`);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/livewire/system/permission-table.blade.php ENDPATH**/ ?>