<div class="d-flex justify-content-between align-items-center mb-3">
  <div class="rows-per-page-wrap">
    <span>Rows per page</span>
    <select class="form-select rows-per-page-select w-auto" wire:model.live.delay="perPage">
      <option value="10">10</option>
      <option value="20">20</option>
      <option value="50">50</option>
      <option value="100">100</option>
    </select>
  </div>
  <button id="deleteBtn" class="btn btn-sm btn-danger rounded-3 ms-2" style="display: none;">
    <i class="ri-delete-bin-line me-1"></i> Delete Selected
  </button>
</div>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/livewire/includes/datatable-pagecount.blade.php ENDPATH**/ ?>