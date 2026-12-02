<div class="row ">
  <div class="col-xl-12 col-lg-12">
    <div class="card modern-layout-card card-h-100">
      <div class="modern-card-header">
        <div class="modern-header-title-wrap">
          <a href="javascript:history.back()" class="modern-back-btn" title="Back">
            <i class="ri-arrow-left-line"></i>
          </a>
          <div class="modern-title-group">
            <h2>{{ $cardHeader }}</h2>
          </div>
        </div>
      </div>
      <div class="card-body">
        {{ $slot }}
      </div>
    </div>
  </div>
</div>
