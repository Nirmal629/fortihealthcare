<div>
    <div class="d-flex filter-small justify-content-end align-items-center mb-2">
        <?php echo $__env->make('livewire.includes.datatable-search', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php echo $__env->make('livewire.includes.datatable-pagecount', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="table-responsive">
        <table class="table table-centered mb-0">
            <?php
                $canEdit = hasUserPermission('admin.scratch-card-rewards.edit');
                $canDelete = hasUserPermission('admin.scratch-card-rewards.delete');
            ?>
            <thead>
                <tr>
                    <th class="sl-col"></th>
                    <th class="">Sl.</th>
                    <th class="">Action</th>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'type',
                        'displayName' => 'Reward Type',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'value',
                        'displayName' => 'Value',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'coupon_code',
                        'displayName' => 'Coupon Code',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'validity_period',
                        'displayName' => 'Validity (Days)',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'status',
                        'displayName' => 'Status',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'valid_to',
                        'displayName' => 'From Date',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php echo $__env->make('livewire.includes.datatable-header-sort', [
                        'colName' => 'valid_to',
                        'displayName' => 'To Date',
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
                <!--[if BLOCK]><![endif]--><?php if(count($rewards) > 0): ?>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $rewards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reward): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                          $hashedID = Hashids::encode($reward->id);

                        ?>
                        <?php $hashedID = Hashids::encode($reward->id); ?>
                        <tr id="row_<?php echo e($hashedID); ?>">
                            <td></td>
                            <td class=""><?php echo e($serialNumber++); ?></td>
                            <td class="table-action">
                                <div class="d-flex">
                                    <a href="<?php echo e($canEdit ? route('admin.scratch-card-rewards.edit', $hashedID) : 'javascript:void(0);'); ?>"
                                       class="action-icon text-info <?php echo e($canEdit ? '' : 'disabled-link'); ?>" title="Edit">
                                        <i class="ri-pencil-line"></i>
                                    </a>
                                    <a href="javascript:void(0);" class="action-icon text-danger <?php echo e($canDelete ? '' : 'disabled-link'); ?>"
                                       title="Remove" onclick="<?php echo e($canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                                        <i class="ri-delete-bin-line"></i>
                                    </a>
                                </div>
                            </td>
                            <td class=""><?php echo e($reward->type); ?></td>
                            <td><?php echo e(displayPrice($reward->value)); ?></td>
                            <td class="">
                                <?php echo e($reward->code ?? 'N/A'); ?>

                                <i class="ri-information-line text-muted ms-1"
                                  data-bs-toggle="tooltip"
                                  data-bs-placement="top"
                                  title="<?php echo e($reward->product ?? 'N/A'); ?>" style="font-size: 20px;"></i>
                            </td>
                            <td class=""><?php echo e($reward->validity_period); ?></td>
                            <td class="">
                                <div class="d-flex justify-content-start align-items-center">
                                    <span class="badge badge-<?php echo e($reward->status ? 'success' : 'danger'); ?>-lighten"
                                          title="<?php echo e($reward->status ? 'Active' : 'Inactive'); ?>" id="status_<?php echo e($hashedID); ?>"
                                          <?php echo e($canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : ''); ?>>
                                        <?php echo e($reward->status ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </div>
                            </td>
                            <td><?php echo e(convertDate($reward->valid_from)); ?></td>
                            <td><?php echo e(convertDate($reward->valid_to)); ?></td>
                            <td class="updatedby">
                                <div class="thumb">
                                    <span class="account-user-avatar">
                                        <img src=<?php echo e(userImageById('admin', $reward->created_by)['thumbnail']); ?> alt="user-image"
                                             width="32" class="rounded-circle">
                                    </span>
                                    <div class="inf">
                                        <?php echo e($reward->created_by ? userNameById('admin', $reward->created_by) : 'N/A'); ?>

                                        <span><?php echo e(convertDateTimeHours($reward->created_at)); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="updatedby">
                                <div class="thumb">
                                    <span class="account-user-avatar">
                                        <img src=<?php echo e(userImageById('admin', $reward->updated_by)['thumbnail']); ?> alt="user-image"
                                             width="32" class="rounded-circle">
                                    </span>
                                    <div class="inf">
                                        <?php echo e($reward->updated_by ? userNameById('admin', $reward->updated_by) : 'N/A'); ?>

                                        <span><?php echo e(convertDateTimeHours($reward->updated_at)); ?></span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                <?php else: ?>
                    <tr>
                        <td colspan="13" class="">
                            <div role="alert" class="alert alert-danger text-center text-danger">No Data Found</div>
                        </td>
                    </tr>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </tbody>
        </table>
    </div>
    <?php echo e($rewards->links('vendor.livewire.bootstrap')); ?>

</div>

<?php $__env->startPush('component-scripts'); ?>
    <script>
        function changeStatus(id) {
            url = `<?php echo e(route('admin.scratch-card-rewards.edit.status', ':id')); ?>`.replace(':id', id);
            changeStatusAjax(url, id);
        }
        function deleteRecord(id) {
            url = `<?php echo e(route('admin.scratch-card-rewards.delete', ':id')); ?>`.replace(':id', id);
            deleteAjax(url);
        }
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/livewire/system/scratch-card-reward-table.blade.php ENDPATH**/ ?>