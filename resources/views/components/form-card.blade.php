<div class="row ">
  <div class="col-xl-12 col-lg-12">
    <div class="card modern-layout-card card-h-100">
      <div class="modern-card-header">
        <div class="modern-header-title-wrap">
          <a href="{{ $backRoute ?? 'javascript:history.back()' }}" class="modern-back-btn" title="Back">
            <i class="ri-arrow-left-line"></i>
          </a>
          <div class="modern-title-group">
            <h2>{{ $formTitle }}</h2>
          </div>
        </div>
      </div>
      <div class="card-body p-4">
        <form id="{{ $formId }}" multipart="multipart/form-data">
          @csrf
          {{ $slot }}
          @if(request()->segment(3) !== 'new-store-setup')
          <div class="row mt-4 pt-3 border-top">
            <div class="col-md-12">
              <div class="d-flex justify-content-between align-items-center">
                <a href="{{ $backRoute }}" title="Back" class="modern-btn-outline">
                  <i class="ri-arrow-left-line me-1"></i> Back
                </a>
                <button type="submit" class="modern-btn-primary">Submit</button>
              </div>
            </div>
          </div>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>
