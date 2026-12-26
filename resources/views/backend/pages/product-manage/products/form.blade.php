@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
  <style>
    .ck.ck-balloon-panel {
      z-index: 99999 !important;
    }

    .ck-editor__editable_inline:not(.ck-comment__input *) {
      height: 300px;
      overflow-y: auto;
    }
  </style>
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$product->id ? [1] : []" />
  <div class="product-form-page">
    <div class="row ">
      <div class="col-xl-12 col-lg-12">
        <div class="card modern-layout-card card-h-100">
          <div class="card-header product-tabs-header">
            <ul class="nav nav-tabs nav-bordered product-header-tabs">
              <li class="nav-item">
                <a href="#page1" data-bs-toggle="tab" aria-expanded="false" class="nav-link active"
                  id="page1-tab">
                  <i class="ri-file-list-3-line me-1"></i>
                  <span>Basic Details</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="#page2" data-bs-toggle="tab" aria-expanded="true" class="nav-link disabled"
                  id="page2-tab">
                  <i class="ri-stack-line me-1"></i>
                  <span>Product Variants</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="#page3" data-bs-toggle="tab" aria-expanded="false" class="nav-link disabled"
                  id="page3-tab">
                  <i class="ri-price-tag-3-line me-1"></i>
                  <span>Pricing & Media</span>
                </a>
              </li>
            </ul>
          </div>
          <input type="hidden" name="p_id" id="p_id" value="{{ Hashids::encode($product->id) ?? '' }}">
          <div class="card-body">
            <div class="tab-content">
              <div class="tab-pane show active" id="page1">
                @include('backend.pages.product-manage.products.partials.product-page')
              </div>
              <div class="tab-pane " id="page2">
                @include('backend.pages.product-manage.products.partials.product-variants')
              </div>
              <div class="tab-pane " id="page3">
                @include('backend.pages.product-manage.products.partials.variant-price-image', ['filter' => false])
                <div class="product-form-footer justify-content-end">
                  <a href="{{ route('admin.products') }}" class="modern-btn-primary">
                    <i class="ri-check-line"></i> Submit
                  </a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('/public/common/js/custom_input.js?v=1' . time()) }}"></script>
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/js/ckeditor5.js') }}"></script>
  <script>
    // Safely encode the product data for JavaScript
    const productData = @json($product ?? []);
  </script>
  <script>
    let ckeditor5Instances = {};
    const editorFields = ['product_details', 'specifications', 'care_maintenance', 'warranty'];


    editorFields.forEach(field => {
      const el = document.getElementById(field);
      if (el) {
        ClassicEditor.create(el, {
            toolbar: [
              'heading', '|',
              'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
              'blockQuote', 'insertTable', 'undo', 'redo', '|',
              'sourceEditing'
            ],
            sourceEditing: {
              allowedTags: true
            },
            htmlSupport: {
              allow: [{
                name: /.*/,
                attributes: true,
                classes: true,
                styles: true
              }]
            }
          })
          .then(editor => {
            ckeditor5Instances[field] = editor;
            editor.ui.view.editable.element.style.height = '300px';

            // ✅ Safely access existing field value
            const existingContent = productData[field] ?? '';
            editor.setData(existingContent);
          })
          .catch(error => {
            console.error(`CKEditor error on ${field}:`, error);
          });
      }
    });
    // Function to reload data into CKEditors from productData
    function reloadCKEditorDataFromProduct() {
      Object.keys(ckeditor5Instances).forEach(field => {
        const content = productData[field] ?? '';
        ckeditor5Instances[field].setData(content);
      });
    }
  </script>
  <script>
    let productId = $('#p_id').val();

    $(document).ready(function() {
      chkDisabled();
      // $(document).on('click', '.back-btn a', function() {
      //   gotoPreviousTab(1); // or dynamically determine the tab number
      // });
    });

    $('#page1').on('click', function() {
      // alert('hi')
      //   gotoPreviousTab(1); // or dynamically determine the tab number
    });

    function chkDisabled() {
      if (!productId) {
        $('#page2-tab').addClass('disabled');
        $('#page3-tab').addClass('disabled');
      } else {
        $('#page2-tab').removeClass('disabled');
        $('#page3-tab').removeClass('disabled');
      }
    }

    function gotoNextTab(tabNumber) {
      console.log(tabNumber);
      var $tab = $('#page' + tabNumber + '-tab');
      $tab.removeClass('disabled');
      $tab[0].click(); // Trigger native click for Bootstrap JS

      existingVariants(true);
      window.scrollTo(0, 0);

      // editorFields.forEach(field => {
      //   const editor = ckeditor5Instances[field];
      //   const el = document.getElementById(field);

      //   if (editor && el && $('#page' + tabNumber).has(el).length) {
      //     const currentData = editor.getData().trim();

      //     if (!currentData) {
      //       const content = existingData[field] ?? '';
      //       editor.setData(content);
      //     }

      //     editor.ui.update();
      //   }
      // });


      existingVariants(true);
      window.scrollTo(0, 0);
    }

    // function gotoPreviousTab(tabNumber) {
    //   alert('hi');
    //   console.log(tabNumber);
    //   console.log('click')
    //   $('#page' + tabNumber + '-tab').removeClass('disabled');
    //   $('.nav-tabs a').removeClass('active');
    //   $('.tab-pane').removeClass('show active');
    //   $('#page' + tabNumber + '-tab').addClass('active');
    //   $('#page' + tabNumber).addClass('show active');
    //   // const editorFields = ['product_details', 'specifications', 'care_maintenance', 'warranty'];


    //   // editorFields.forEach(field => {
    //   //   const editor = ckeditor5Instances[field];
    //   //   const el = document.getElementById(field);

    //   //   if (editor && el && $('#page' + tabNumber).has(el).length) {
    //   //     const currentData = editor.getData().trim();

    //   //     if (!currentData) {
    //   //       const content = existingData[field] ?? '';
    //   //       console.log(content)
    //   //       editor.setData(content);
    //   //     }

    //   //     editor.ui.update();
    //   //   }
    //   // });


    //   existingVariants(true);
    //   window.scrollTo(0, 0);
    // }
  </script>
@endsection
