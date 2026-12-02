<?php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
?>

<div>
  <!--[if BLOCK]><![endif]--><?php if($paginator->total() > 0): ?>
    <div class="modern-pagination-container">
      <div class="modern-pagination-info">
        Showing <strong><?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?></strong> of <strong><?php echo e($paginator->total()); ?></strong> results
      </div>

      <div class="modern-pagination-right">
        <nav aria-label="Table pagination">
          <ul class="pagination mb-0 align-items-center" style="gap: 4px;">
            
            <li class="page-item <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?>">
              <button type="button" class="page-link modern-page-link" wire:click="gotoPage(1, '<?php echo e($paginator->getPageName()); ?>')" x-on:click="<?php echo e($scrollIntoViewJsSnippet); ?>" <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?> aria-label="First">
                <span aria-hidden="true">&laquo;</span>
              </button>
            </li>

            
            <li class="page-item <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?>">
              <button type="button" class="page-link modern-page-link" wire:click="previousPage('<?php echo e($paginator->getPageName()); ?>')" x-on:click="<?php echo e($scrollIntoViewJsSnippet); ?>" <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?> aria-label="Previous">
                <span aria-hidden="true">&lsaquo;</span>
              </button>
            </li>

            
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                <!--[if BLOCK]><![endif]--><?php if(is_string($element)): ?>
                    <li class="page-item disabled"><span class="page-link modern-page-link"><?php echo e($element); ?></span></li>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                
                <!--[if BLOCK]><![endif]--><?php if(is_array($element)): ?>
                    <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="page-item <?php echo e($page == $paginator->currentPage() ? 'active' : ''); ?>">
                          <button type="button" class="page-link modern-page-link" wire:click="gotoPage(<?php echo e($page); ?>, '<?php echo e($paginator->getPageName()); ?>')" x-on:click="<?php echo e($scrollIntoViewJsSnippet); ?>">
                            <?php echo e($page); ?>

                          </button>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->

            
            <li class="page-item <?php echo e($paginator->hasMorePages() ? '' : 'disabled'); ?>">
              <button type="button" class="page-link modern-page-link" wire:click="nextPage('<?php echo e($paginator->getPageName()); ?>')" x-on:click="<?php echo e($scrollIntoViewJsSnippet); ?>" <?php echo e($paginator->hasMorePages() ? '' : 'disabled'); ?> aria-label="Next">
                <span aria-hidden="true">&rsaquo;</span>
              </button>
            </li>

            
            <li class="page-item <?php echo e($paginator->currentPage() == $paginator->lastPage() ? 'disabled' : ''); ?>">
              <button type="button" class="page-link modern-page-link" wire:click="gotoPage(<?php echo e($paginator->lastPage()); ?>, '<?php echo e($paginator->getPageName()); ?>')" x-on:click="<?php echo e($scrollIntoViewJsSnippet); ?>" <?php echo e($paginator->currentPage() == $paginator->lastPage() ? 'disabled' : ''); ?> aria-label="Last">
                <span aria-hidden="true">&raquo;</span>
              </button>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/vendor/livewire/bootstrap.blade.php ENDPATH**/ ?>