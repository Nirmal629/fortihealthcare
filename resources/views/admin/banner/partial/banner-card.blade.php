@php
  $slotItems = isset($customBanners[$key]) ? $customBanners[$key] : collect();
  $slotCount = is_countable($slotItems) ? count($slotItems) : 0;

  $uploadedImages = [];
  if ($slotCount > 0) {
      foreach ($slotItems as $banner) {
          $settings = json_decode($banner['settings'] ?? '{}', true) ?: [];
          $img = $settings['image'] ?? ($settings['coordinates_image'] ?? null);
          if (!empty($img)) {
              $uploadedImages[] = [
                  'file' => $img,
                  'alt' => $settings['alt_text'] ?? ($banner['title'] ?? $value['display_name']),
              ];
          }
      }
  }

  $staticImages = [
      'Ticker' => 'ticker.png',
      'Sale Block Full Width' => 'sale_block.png',
      'Subscribe Banner' => 'subscribe.png',
      'Hero Slider' => 'banner.png',
      'Hover Card' => 'hover_card.png',
      'Block Wrap' => 'block-wrap.png',
      'Brand Carousel' => 'brand.png',
      'Four Hover Cards' => '4-hover-card.png',
      'Keep Flowing Banner' => 'keep-flowing.png',
      'Shop Page Banner' => 'shop_page_banner.png',
      'Category page banner' => 'category_page_banner.png',
      'Category Sale Block' => 'category_sale_block.png',
      'Hot Deals Category Banner' => 'category_deals.png',
      'Login Page Banner' => 'login_banner.png',
      'Category Page Headline Banner' => 'category_page_headline.png',
      'App Splash Logo Banner' => 'app_intro.png',
      'App Journey Screen Banner' => 'app_splash.png',
      'App Category Page Checkout Collections' => 'category_page_app_collections.png',
      'App Home Landing Inner Banner' => 'app_home_landing_inner.png',
      'Home Page Top Category Banner' => 'home_page_top_category_banner.png',
      'Blog Page Banner' => 'blog_page_banner.png',
      'Book Collection Banner' => 'book_collection_banner.png',
      'Mega Menu Banner' => 'mega_menu_banner.png',
      'Shop Details Page Banner' => 'shop_details.png',
      'Home Page Trending Products Banner' => 'home_page_top_category_banner.png',
  ];
  $fallback = $staticImages[$value['display_name']] ?? null;
  $editUrl = route('admin.banners.edit-banner', ['key' => $key]);
@endphp

<div class="banner-slot-card h-100">
  <div class="banner-slot-card-top">
    <div class="banner-slot-heading">
      <h5 class="banner-slot-title" title="{{ $value['display_name'] }}">
        {{ $value['display_name'] }}
      </h5>
      <div class="banner-slot-meta">
        <span class="banner-meta-pill {{ $slotCount > 0 ? 'banner-meta-active' : 'banner-meta-empty' }}"
          title="{{ $slotCount }} {{ $slotCount === 1 ? 'item' : 'items' }}">
          {{ $slotCount }}
        </span>
        @if (!empty($value['default_image_size']))
          <span class="banner-meta-pill banner-meta-size" title="Recommended image dimensions">
            <i class="ri-aspect-ratio-line"></i>
            <span>{{ $value['default_image_size'] }}</span>
          </span>
        @endif
      </div>
    </div>

    <a href="{{ $editUrl }}" class="banner-card-edit-btn" title="Edit {{ $value['display_name'] }}"
      aria-label="Edit {{ $value['display_name'] }}">
      <i class="ri-pencil-line"></i>
    </a>
  </div>

  <a href="{{ $editUrl }}" class="banner-preview-stage" aria-label="Manage {{ $value['display_name'] }}">
    @if (count($uploadedImages) > 0)
      <span class="banner-stage-badge banner-stage-live">
        <i class="ri-image-line"></i> Live
      </span>
      @if (count($uploadedImages) === 1)
        <img src="{{ asset('public/uploads/banners/' . $uploadedImages[0]['file']) }}"
          alt="{{ $uploadedImages[0]['alt'] }}" class="banner-stage-single-img" loading="lazy">
      @else
        <div class="banner-stage-grid {{ count($uploadedImages) === 2 ? 'grid-two' : 'grid-multi' }}">
          @foreach (array_slice($uploadedImages, 0, 4) as $thumb)
            <div class="banner-stage-thumb">
              <img src="{{ asset('public/uploads/banners/' . $thumb['file']) }}" alt="{{ $thumb['alt'] }}" loading="lazy">
            </div>
          @endforeach
        </div>
        @if (count($uploadedImages) > 4)
          <span class="banner-stage-more">+{{ count($uploadedImages) - 4 }} more</span>
        @endif
      @endif
    @elseif ($fallback)
      <span class="banner-stage-badge banner-stage-reference">
        <i class="ri-layout-2-line"></i> Preview Guide
      </span>
      <img src="{{ asset('public/backend/assetss/images/static_images/' . $fallback) }}"
        alt="{{ $value['display_name'] }} preview" class="banner-stage-single-img banner-stage-fallback-img" loading="lazy">
    @else
      <div class="banner-stage-placeholder">
        <span class="banner-stage-placeholder-icon">
          <i class="ri-layout-4-line"></i>
        </span>
        <span class="banner-stage-placeholder-text">Content / Configuration Slot</span>
      </div>
    @endif

    <span class="banner-preview-hover-cta">
      <i class="ri-settings-3-line"></i> Configure Slot
    </span>
  </a>
</div>
