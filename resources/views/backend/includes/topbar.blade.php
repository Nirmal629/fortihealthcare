<div class="navbar-custom">
  <div class="topbar container-fluid">
    @php
      $resolvedBreadcrumbs = $headerBreadcrumbs ?? \App\View\Components\Breadcrumb::buildBreadcrumbs();
      $resolvedPageTitle = $headerPageTitle ?? ($pageTitle ?? (!empty($resolvedBreadcrumbs) ? end($resolvedBreadcrumbs)['label'] : 'Admin Portal'));
    @endphp
    <button type="button" class="mobile-sidebar-toggle-btn" id="mobile-sidebar-toggle-btn" title="Open Menu" aria-label="Toggle Sidebar Menu">
      <i class="ri-menu-2-line"></i>
    </button>

    <div class="topbar-header-left">
      @if (!empty($resolvedPageTitle))
        <h1 class="portal-brand-title">{{ $resolvedPageTitle }}</h1>
      @endif
      @if (!empty($resolvedBreadcrumbs))
        <nav aria-label="breadcrumb" class="topbar-breadcrumb-nav">
          <ol class="breadcrumb modern-page-breadcrumb">
            @foreach ($resolvedBreadcrumbs as $index => $breadcrumb)
              <li class="breadcrumb-item {{ $index == count($resolvedBreadcrumbs) - 1 ? 'active' : '' }}">
                @if ($index < count($resolvedBreadcrumbs) - 1)
                  <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                @else
                  <span>{{ $breadcrumb['label'] }}</span>
                @endif
              </li>
            @endforeach
          </ol>
        </nav>
      @endif
    </div>

    <div class="topbar-right-controls">
      <span class="modern-date-badge topbar-date-badge d-none d-md-inline-flex">
        <i class="ri-calendar-line"></i>
        <span>{{ now()->format('l, d M Y') }}</span>
      </span>

      <!-- Dark / Light Mode Toggle Button (Matching Screenshot Moon Icon) -->
      <div class="theme-toggle-btn" id="light-dark-mode" data-bs-toggle="tooltip" data-bs-placement="left" title="Theme Mode">
        <i class="ri-moon-line font-20"></i>
      </div>

      <!-- User Profile (Matching Screenshot Circular Avatar + User / Admin) -->
      @php
        $adminUser = user('admin');
        $adminImg = $adminUser ? userImageById('admin', $adminUser->id)['thumbnail'] : null;
        $adminRole = ($adminUser && isset($adminUser->roles) && count($adminUser->roles) > 0) ? $adminUser->roles[0]->name : 'Admin';
        $adminDisplayName = $adminUser && !empty($adminUser->first_name) ? $adminUser->first_name : 'User';
      @endphp
      <div class="dropdown">
        <a class="topbar-user-profile dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
          <div class="topbar-avatar-badge">
            @if ($adminImg && !str_contains($adminImg, 'avatar-1.jpg'))
              <img src="{{ $adminImg }}" alt="user-image" id="admin-avatar">
            @else
              <i class="ri-user-3-line"></i>
            @endif
          </div>
          <div class="topbar-user-info d-none d-sm-flex">
            <span class="topbar-user-name" id="topbar-adminName">{{ $adminDisplayName }}</span>
            <span class="topbar-user-role" id="topbar-adminRole">{{ $adminRole }}</span>
          </div>
        </a>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown shadow-sm border-0">
          <div class="dropdown-header noti-title">
            <h6 class="text-overflow m-0">Welcome !</h6>
          </div>

          <a href="{{ route('admin.profile') }}" class="dropdown-item">
            <i class="mdi mdi-account-circle me-1"></i>
            <span>My Profile</span>
          </a>

          <a href="{{ route('admin.profile') }}#changepassword" id="changePasswordMenu" class="dropdown-item">
            <i class="mdi mdi-account-edit me-1"></i>
            <span>Change Password</span>
          </a>

          <div class="dropdown-divider"></div>

          <a href="{{ route('admin.logout') }}" class="dropdown-item text-danger">
            <i class="mdi mdi-logout me-1"></i>
            <span>Logout</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      if (window.location.hash) {
        let t = window.location.hash.substring(1),
          n = document.getElementById("v-pills-" + t + "-tab");
        if (n) {
          new bootstrap.Tab(n).show();
        }
      }
    });
  </script>
@endpush
