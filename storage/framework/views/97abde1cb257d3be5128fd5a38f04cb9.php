<?php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';

$currentPage = (int) $paginator->currentPage();
$lastPage = (int) $paginator->lastPage();
$maxVisiblePages = 5;

if ($lastPage <= $maxVisiblePages) {
    $startPage = 1;
    $endPage = $lastPage;
} else {
    $startPage = max(1, min($currentPage - 3, $lastPage - ($maxVisiblePages - 1)));
    $endPage = min($lastPage, $startPage + ($maxVisiblePages - 1));
}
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

            
            <!--[if BLOCK]><![endif]--><?php for($page = $startPage; $page <= $endPage; $page++): ?>
              <li class="page-item <?php echo e($page == $currentPage ? 'active' : ''); ?>" wire:key="paginator-<?php echo e($paginator->getPageName()); ?>-page-<?php echo e($page); ?>">
                <button type="button" class="page-link modern-page-link" wire:click="gotoPage(<?php echo e($page); ?>, '<?php echo e($paginator->getPageName()); ?>')" x-on:click="<?php echo e($scrollIntoViewJsSnippet); ?>">
                  <?php echo e($page); ?>

                </button>
              </li>
            <?php endfor; ?><!--[if ENDBLOCK]><![endif]-->

            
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