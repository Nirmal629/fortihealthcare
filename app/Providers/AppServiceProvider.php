<?php

namespace App\Providers;

use App\Contracts\CommonServiceInterface;
use App\Models\CmsPage;
use App\Models\CustomBanner;
use App\Models\MenuItem;
use App\Models\ProductCategory;
use Illuminate\Support\ServiceProvider;
use App\Services\Backend\CommonService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use App\Models\SiteSetting;
use App\Models\State;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use PHPOpenSourceSaver\JWTAuth\Claims\Custom;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    $this->app->bind(CommonServiceInterface::class, CommonService::class);
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    Blade::if('routeExists', function ($routeName) {
      return Route::has($routeName);
    });

    // Prefix Livewire script & update URIs with the active request base path (works on XAMPP subdirectories & root domains)
    $this->app->booted(function () {
      Blade::directive('livewireScripts', function ($expression) {
        $arg = trim((string) $expression);
        return '{!! \\App\\Providers\\AppServiceProvider::renderLivewireScripts(' . ($arg !== '' ? $arg : '[]') . ') !!}';
      });
    });

    View::composer('*', function ($view) {
      $viewName = $view->getName();

      // Skip storefront queries for backend & Livewire partial renders
      if (
        str_starts_with($viewName, 'backend.') ||
        str_starts_with($viewName, 'livewire.') ||
        str_starts_with($viewName, 'components.') ||
        str_starts_with($viewName, 'vendor.') ||
        str_starts_with($viewName, 'errors::')
      ) {
        return;
      }

      static $cachedRequestId = null;
      static $cachedFrontendData = null;

      $currentRequestId = $this->app->bound('request') ? spl_object_id(request()) : 0;
      if ($cachedRequestId !== $currentRequestId || $cachedFrontendData === null) {
        $cachedRequestId = $currentRequestId;

        $menus = ProductCategory::with(['children', 'children.children'])
          ->where('parent_id', 0)
          ->take(7)
          ->get(['id', 'title', 'slug', 'category_image']);

        $pages = CmsPage::whereNull('deleted_at')
          ->where('status', 1)
          ->where('slug', '!=', 'faqs')
          ->orderBy('title', 'asc')
          ->get()
          ->keyBy('slug');

        $cachedFrontendData = [
          'navMenus' => $menus,
          'siteSettings' => SiteSetting::pluck('value', 'key')->toArray(),
          'states' => State::getIndianStates(),
          'pages' => $pages,
          'privacy_policy_page' => $pages->get('privacy-policy'),
          'terms_and_conditions_page' => $pages->get('terms-of-use'),
        ];
      }

      $view->with($cachedFrontendData);
    });

    Paginator::useBootstrap();
  }

  public static function renderLivewireScripts(array $options = []): string
  {
    $html = \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts($options);
    $baseUrl = app()->bound('request') ? rtrim(request()->getBaseUrl(), '/') : '';

    if ($baseUrl !== '') {
      $html = str_replace(
        ['src="/livewire/', 'data-update-uri="/livewire/'],
        ['src="' . $baseUrl . '/livewire/', 'data-update-uri="' . $baseUrl . '/livewire/'],
        $html
      );
    }

    return $html;
  }
}
