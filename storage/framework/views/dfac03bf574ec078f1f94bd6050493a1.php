<!-- ========== Left Sidebar Start ========== -->
<div class="leftside-menu">

  <!-- Sidebar Brand Area -->
  <div class="sidebar-header-area">
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-brand-box text-decoration-none">
      <img src="<?php echo e(siteLogo()); ?>" alt="Fortier Healthcare" class="sidebar-brand-img" style="height: 38px; width: auto; max-width: 48px; object-fit: contain; border-radius: 4px;">
      <div class="d-flex flex-column text-start" style="line-height: 1.15;">
        <span class="sidebar-brand-text" style="font-size: 15px; font-weight: 700; color: #0f172a; letter-spacing: -0.3px;">Fortier Healthcare</span>
        <span class="sidebar-brand-subtext" style="font-size: 10px; color: #f0b334; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">Pvt. Ltd.</span>
      </div>
    </a>

    <!-- Sidebar Collapse / Expand Toggle Button -->
    <button class="sidebar-toggle-btn sidebar-collapse-toggle" type="button" id="sidebar-toggle-btn" title="Collapse Sidebar" aria-label="Toggle Sidebar Navigation">
      <i class="ri-side-bar-line"></i>
    </button>

    <!-- Hidden Sidenav Size Radios for Hyper ThemeCustomizer Integration -->
    <div class="d-none" style="display:none !important;" aria-hidden="true">
      <input type="radio" name="data-sidenav-size" id="sidenav-size-default" value="default">
      <input type="radio" name="data-sidenav-size" id="sidenav-size-condensed" value="condensed">
    </div>
  </div>

  <!-- Sidebar Menu Items -->
  <div class="h-100 flex-grow-1" id="leftside-menu-container" data-simplebar>
    <ul class="side-nav">

      <!-- Dashboard -->
      <li class="side-nav-item">
        <a href="<?php echo e(route('admin.dashboard')); ?>"
          class="side-nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
          <i class="ri-dashboard-line"></i>
          <span>Dashboard</span>
        </a>
      </li>

      
      <?php if(isset($menus) && is_array($menus)): ?>
        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $currentRoute = request()->route() ? request()->route()->getName() : '';
            $isParentActive = false;

            if (!empty($menu['submodules'])) {
                foreach ($menu['submodules'] as $submodule) {
                    if (\Illuminate\Support\Str::startsWith($currentRoute, $submodule['path'])) {
                        $isParentActive = true;
                        break;
                    }
                }
            }
          ?>

          <li class="side-nav-item <?php echo e(!empty($menu['submodules']) ? 'has-submodules' : ''); ?> <?php echo e($isParentActive ? 'menuitem-active' : ''); ?>">

            <!-- Parent Menu -->
            <a data-bs-toggle="collapse" href="#sidebar<?php echo e($menu['id']); ?>"
              class="side-nav-link <?php echo e($isParentActive ? 'active' : ''); ?>"
              aria-expanded="<?php echo e($isParentActive ? 'true' : 'false'); ?>">

              <i class="<?php echo e(!empty($menu['icon']) ? $menu['icon'] : 'ri-folder-line'); ?>"></i>
              <span><?php echo e($menu['name']); ?></span>

              <?php if(!empty($menu['submodules'])): ?>
                <span class="menu-arrow"></span>
              <?php endif; ?>
            </a>

            <!-- Submenus -->
            <?php if(!empty($menu['submodules'])): ?>
              <div class="collapse <?php echo e($isParentActive ? 'show' : ''); ?>" id="sidebar<?php echo e($menu['id']); ?>">

                <ul class="side-nav-second-level">

                  <?php $__currentLoopData = $menu['submodules']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submodule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $isActive = \Illuminate\Support\Str::startsWith($currentRoute, $submodule['path']);
                    ?>

                    <li>
                      <?php if (\Illuminate\Support\Facades\Blade::check('routeExists', $submodule['path'])): ?>
                        <a href="<?php echo e(route($submodule['path'])); ?>" class="<?php echo e($isActive ? 'active' : ''); ?>">
                          <span class="submenu-dot"></span>
                          <span><?php echo e($submodule['name']); ?></span>
                        </a>
                      <?php else: ?>
                        <a href="<?php echo e(route('coming-soon')); ?>">
                          <span class="submenu-dot"></span>
                          <span><?php echo e($submodule['name']); ?></span>
                        </a>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </ul>
              </div>
            <?php endif; ?>

          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>

    </ul>
  </div>

  <!-- Sidebar Footer (Matching Screenshot "Signed in as Admin") -->
  <?php
    $currentAdmin = user('admin');
    $currentRoleName = ($currentAdmin && isset($currentAdmin->roles) && count($currentAdmin->roles) > 0) 
      ? $currentAdmin->roles[0]->name 
      : 'Admin';
  ?>
  <div class="modern-sidebar-footer">
    Signed in as <strong><?php echo e($currentRoleName); ?></strong>
  </div>

  <div class="clearfix"></div>
</div>
<div class="mobile-sidebar-backdrop" id="mobile-sidebar-backdrop" aria-hidden="true"></div>
<!-- ========== Left Sidebar End ========== -->

<?php $__env->startPush('component-scripts'); ?>
  <script>
    (function() {
      "use strict";

      // 1. Monkey-patch Hyper's ThemeCustomizer to strictly respect manual toggle and prevent hidden sidebar states
      function sanitizeDesktopSize(size) {
        if (!size || size === "full" || size === "fullscreen") {
          return "default";
        }
        return size;
      }

      function closeMobileDrawer() {
        document.documentElement.classList.remove("sidebar-enable");
        if (document.body) {
          document.body.classList.remove("sidebar-enable");
        }
      }

      function patchHyperThemeCustomizer() {
        try {
          if (window.ThemeCustomizer && window.ThemeCustomizer.prototype) {
            if (!window.ThemeCustomizer.prototype._origAdjustLayout) {
              window.ThemeCustomizer.prototype._origAdjustLayout = window.ThemeCustomizer.prototype._adjustLayout;
              window.ThemeCustomizer.prototype._adjustLayout = function() {
                if (window.innerWidth <= 991.98) {
                  this.changeLeftbarSize("default", false);
                  return;
                }
                closeMobileDrawer();
                var storedSize = sessionStorage.getItem("__DASH_SIDENAV_SIZE__");
                var currentAttr = document.documentElement.getAttribute("data-sidenav-size");
                var userSize = sanitizeDesktopSize(storedSize || currentAttr || "default");
                if (this.config && this.config.sidenav) {
                  this.config.sidenav.size = userSize;
                }
                this.changeLeftbarSize(userSize, true);
              };
            }

            if (!window.ThemeCustomizer.prototype._origChangeLeftbarSize) {
              window.ThemeCustomizer.prototype._origChangeLeftbarSize = window.ThemeCustomizer.prototype.changeLeftbarSize;
              window.ThemeCustomizer.prototype.changeLeftbarSize = function(size, persist) {
                window.__themeCustomizerInstance = this;
                if (window.innerWidth > 991.98 && (size === "full" || size === "fullscreen")) {
                  arguments[0] = "default";
                }
                return window.ThemeCustomizer.prototype._origChangeLeftbarSize.apply(this, arguments);
              };
            }
          }
        } catch (e) {}
      }

      patchHyperThemeCustomizer();

      // Immediately ensure desktop doesn't stay stuck in hidden "full" / "fullscreen" state
      (function ensureVisibleInitialSidebar() {
        var initial = document.documentElement.getAttribute("data-sidenav-size");
        if (window.innerWidth > 991.98 && (initial === "full" || initial === "fullscreen" || !initial)) {
          var saved = null;
          try {
            saved = sessionStorage.getItem("__DASH_SIDENAV_SIZE__");
          } catch (e) {}
          document.documentElement.setAttribute("data-sidenav-size", sanitizeDesktopSize(saved));
          closeMobileDrawer();
        }
      })();

      function getSidenavSize() {
        return document.documentElement.getAttribute("data-sidenav-size") || "default";
      }

      function updateToggleUI(isCondensed) {
        var toggleBtns = document.querySelectorAll("#sidebar-toggle-btn, .sidebar-collapse-toggle, .sidebar-toggle-btn");
        toggleBtns.forEach(function(btn) {
          if (isCondensed) {
            btn.setAttribute("title", "Expand Sidebar");
            btn.setAttribute("aria-label", "Expand Sidebar Navigation");
          } else {
            btn.setAttribute("title", "Collapse Sidebar");
            btn.setAttribute("aria-label", "Collapse Sidebar Navigation");
          }
        });
      }

      function setSidenavSize(size) {
        var html = document.documentElement;
        var isCondensed = (size === "condensed");

        // 1. Update HTML attribute directly
        html.setAttribute("data-sidenav-size", size);
        updateToggleUI(isCondensed);

        // 2. Sync hidden radio input to keep Hyper ThemeCustomizer listeners updated
        var radio = document.getElementById("sidenav-size-" + size);
        if (radio) {
          radio.checked = true;
          try {
            radio.dispatchEvent(new Event("change", { bubbles: true }));
          } catch (e) {}
        }

        // 3. Keep running ThemeCustomizer instance in sync
        if (window.__themeCustomizerInstance && window.__themeCustomizerInstance.config && window.__themeCustomizerInstance.config.sidenav) {
          window.__themeCustomizerInstance.config.sidenav.size = size;
        }

        // 4. Synchronize state across page refreshes
        try {
          sessionStorage.setItem("__DASH_SIDENAV_SIZE__", size);
          var configStr = sessionStorage.getItem("__DASH_CONFIG__");
          var config = configStr ? JSON.parse(configStr) : {};
          if (!config.sidenav) config.sidenav = {};
          config.sidenav.size = size;
          sessionStorage.setItem("__DASH_CONFIG__", JSON.stringify(config));
          if (window.config && window.config.sidenav) {
            window.config.sidenav.size = size;
          }
        } catch (err) {}

        // 5. Safely notify charts / responsive layout after transition completes without reverting
        setTimeout(function() {
          window.dispatchEvent(new Event("resize"));
        }, 200);
      }

      var lastToggleTimestamp = 0;
      function toggleSidebar(e) {
        if (e) {
          e.preventDefault();
          e.stopPropagation();
        }

        var now = Date.now();
        if (now - lastToggleTimestamp < 250) {
          return; // Prevent accidental rapid double-firing
        }
        lastToggleTimestamp = now;

        // Immediately close any open flyout
        var flyout = document.getElementById("sidebar-condensed-flyout");
        if (flyout) flyout.style.display = "none";

        // Mobile & tablet viewport handling (matches @media max-width: 991.98px drawer)
        if (window.innerWidth <= 991.98) {
          var isOpen = document.documentElement.classList.contains("sidebar-enable") ||
            (document.body && document.body.classList.contains("sidebar-enable"));
          if (isOpen) {
            closeMobileDrawer();
          } else {
            document.documentElement.classList.add("sidebar-enable");
            if (document.body) {
              document.body.classList.add("sidebar-enable");
            }
          }
          return;
        }

        var current = getSidenavSize();
        var next = (current === "condensed") ? "default" : "condensed";
        setSidenavSize(next);
      }

      // Capture phase delegation guarantees click is handled even if bubbling is stopped
      document.addEventListener("click", function(e) {
        if (e.target.closest("#mobile-sidebar-backdrop")) {
          closeMobileDrawer();
          return;
        }
        var btn = e.target.closest("#sidebar-toggle-btn, #mobile-sidebar-toggle-btn, .mobile-sidebar-toggle-btn, .sidebar-collapse-toggle, .sidebar-toggle-btn");
        if (btn) {
          toggleSidebar(e);
        }
      }, true);

      document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && window.innerWidth <= 991.98) {
          closeMobileDrawer();
        }
      });

      window.addEventListener("resize", function() {
        if (window.innerWidth > 991.98) {
          closeMobileDrawer();
          var cur = getSidenavSize();
          if (cur === "full" || cur === "fullscreen") {
            var saved = null;
            try {
              saved = sessionStorage.getItem("__DASH_SIDENAV_SIZE__");
            } catch (e) {}
            setSidenavSize(sanitizeDesktopSize(saved));
          }
        }
      });

      document.addEventListener("DOMContentLoaded", function() {
        patchHyperThemeCustomizer();
        var current = getSidenavSize();
        updateToggleUI(current === "condensed");

        var btn = document.getElementById("sidebar-toggle-btn");
        if (btn) {
          btn.addEventListener("click", toggleSidebar);
        }
      });
    })();

    document.addEventListener("DOMContentLoaded", function() {

      // Floating portal flyout for condensed sidebar (Never clipped by SimpleBar or overflow)
      var flyout = document.getElementById("sidebar-condensed-flyout");
      if (!flyout) {
        flyout = document.createElement("div");
        flyout.id = "sidebar-condensed-flyout";
        flyout.className = "sidebar-condensed-flyout";
        document.body.appendChild(flyout);
      }

      var hideTimeout = null;

      function isCondensed() {
        return document.documentElement.getAttribute("data-sidenav-size") === "condensed";
      }

      function showFlyout(item) {
        clearTimeout(hideTimeout);
        if (!isCondensed()) {
          flyout.style.display = "none";
          return;
        }

        var rect = item.getBoundingClientRect();
        var link = item.querySelector(".side-nav-link");
        if (!link) return;

        var icon = link.querySelector("i");
        var iconClass = icon ? icon.className : "ri-folder-line";
        var nameSpan = link.querySelector("span:not(.menu-arrow)");
        var menuName = nameSpan ? nameSpan.textContent.trim() : "";

        var hasSubmodules = item.classList.contains("has-submodules");
        var secondLevel = item.querySelector(".side-nav-second-level");

        if (hasSubmodules && secondLevel) {
          var html = '<div class="flyout-header"><i class="' + iconClass + '"></i><span>' + menuName + '</span></div>';
          html += '<ul class="flyout-list">';

          var links = secondLevel.querySelectorAll("li a");
          links.forEach(function(a) {
            var href = a.getAttribute("href");
            var isActive = a.classList.contains("active");
            var textSpan = a.querySelector("span:not(.submenu-dot)") || a;
            var text = textSpan ? textSpan.textContent.trim() : a.textContent.trim();
            html += '<li><a href="' + href + '" class="' + (isActive ? 'active' : '') + '"><span class="submenu-dot"></span><span>' + text + '</span></a></li>';
          });

          html += '</ul>';
          flyout.innerHTML = html;
          flyout.className = "sidebar-condensed-flyout flyout-submenu";
          flyout.style.display = "block";

          var flyoutHeight = flyout.offsetHeight || 220;
          var topPos = rect.top;
          if (topPos + flyoutHeight > window.innerHeight - 10) {
            topPos = Math.max(10, window.innerHeight - flyoutHeight - 10);
          }

          flyout.style.top = topPos + "px";
          flyout.style.left = "70px";
        } else {
          // Single item tooltip
          flyout.innerHTML = '<span>' + menuName + '</span>';
          flyout.className = "sidebar-condensed-flyout flyout-tooltip";
          flyout.style.display = "flex";

          var tooltipHeight = flyout.offsetHeight || 38;
          var topPos = rect.top + (rect.height - tooltipHeight) / 2;

          flyout.style.top = topPos + "px";
          flyout.style.left = "70px";
        }
      }

      function scheduleHide() {
        hideTimeout = setTimeout(function() {
          flyout.style.display = "none";
        }, 140);
      }

      document.addEventListener("mouseover", function(e) {
        if (!isCondensed()) {
          flyout.style.display = "none";
          return;
        }

        var navItem = e.target.closest(".leftside-menu .side-nav-item");
        if (navItem) {
          showFlyout(navItem);
          return;
        }

        if (e.target.closest("#sidebar-condensed-flyout")) {
          clearTimeout(hideTimeout);
          return;
        }

        scheduleHide();
      });

      flyout.addEventListener("mouseenter", function() {
        clearTimeout(hideTimeout);
      });

      flyout.addEventListener("mouseleave", function() {
        scheduleHide();
      });

      window.addEventListener("scroll", function() {
        flyout.style.display = "none";
      }, true);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/backend/includes/sidebar.blade.php ENDPATH**/ ?>