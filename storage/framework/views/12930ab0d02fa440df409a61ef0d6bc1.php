<th style="cursor: pointer;" wire:click="sortByCol('<?php echo e($colName); ?>')">
  <div class="d-flex align-items-center justify-content-between">
    <span><?php echo e($displayName); ?></span>
    <!--[if BLOCK]><![endif]--><?php if($sortColumn != $colName): ?>
      <i class="ri-arrow-up-down-line ms-1 text-muted" style="font-size: 14px; opacity: 0.5;"></i>
    <?php elseif($sortDirection == 'ASC'): ?>
      <i class="ri-arrow-up-line ms-1 text-primary" style="font-size: 14px; font-weight: bold;"></i>
    <?php else: ?>
      <i class="ri-arrow-down-line ms-1 text-primary" style="font-size: 14px; font-weight: bold;"></i>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
  </div>
</th>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/livewire/includes/datatable-header-sort.blade.php ENDPATH**/ ?>