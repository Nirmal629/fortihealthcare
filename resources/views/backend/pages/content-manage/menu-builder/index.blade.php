@extends('backend.layouts.app')
@section('page-styles')
  <link rel="stylesheet" href="{{ asset('/public/common/css/nestable.min.css') }}">
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="menu-builder-page">
    <x-basic-card :cardHeader="$cardHeader">
      <div class="row g-3">
        <div class="col-lg-4 col-md-12">
          {{-- Add Menu Item Panel --}}
          <form class="menu-builder-panel mb-0" id="menu-add">
            <div class="menu-panel-header">
              <span class="menu-panel-icon"><i class="ri-menu-add-line"></i></span>
              <div>
                <h5 class="menu-panel-title mb-0">Add Menu Item</h5>
                <p class="menu-panel-subtitle mb-0">Create a custom link or pick a category</p>
              </div>
            </div>

            <div class="menu-source-switch mb-3" role="radiogroup" aria-label="Menu item source">
              <div class="menu-source-option">
                <input class="form-check-input" type="radio" name="radioDefault" id="radioCustom" checked>
                <label class="menu-source-label" for="radioCustom">
                  <i class="ri-links-line"></i>
                  <span>Custom Link</span>
                </label>
              </div>
              <div class="menu-source-option">
                <input class="form-check-input" type="radio" name="radioDefault" id="radioCategory">
                <label class="menu-source-label" for="radioCategory">
                  <i class="ri-folder-3-line"></i>
                  <span>Category</span>
                </label>
              </div>
            </div>

            <div id="addCustomContainer">
              <div class="mb-3 required">
                <label for="addInputName" class="form-label banner-field-label">Name</label>
                <input type="text" class="form-control banner-field-control" id="addInputName" placeholder="e.g. Healthcare Devices">
              </div>
              <div class="mb-3 required">
                <label for="addInputSlug" class="form-label banner-field-label">Link / Slug</label>
                <input type="text" class="form-control banner-field-control" id="addInputSlug" placeholder="e.g. healthcare-devices">
              </div>
            </div>

            <div class="mb-3" id="addCategoryContainer" style="display: none;">
              <label for="parent_category" class="form-label banner-field-label">Select Category</label>
              <select name="parent_category" id="parent_category" class="form-select banner-field-control select2">
                <option value="">Choose a category...</option>
                {!! renderCategoryOptions($categories, 0) !!}
              </select>
              <div id="parent_id-error-container"></div>
            </div>

            <button type="submit" class="btn menu-primary-btn w-100">
              <i class="ri-add-line"></i>
              <span>Add Item</span>
            </button>
          </form>

          {{-- Edit Menu Item Panel --}}
          <form class="menu-builder-panel menu-editor-panel mb-0" id="menu-editor" style="display: none;">
            <div class="menu-panel-header">
              <span class="menu-panel-icon menu-panel-icon-edit"><i class="ri-edit-box-line"></i></span>
              <div class="min-w-0">
                <h5 class="menu-panel-title mb-0 text-truncate">
                  Editing: <span id="currentEditName" class="text-primary"></span>
                </h5>
                <p class="menu-panel-subtitle mb-0">Update the label or destination link below</p>
              </div>
            </div>

            <div class="mb-3 required">
              <label for="editInputName" class="form-label banner-field-label">Name</label>
              <input type="text" class="form-control banner-field-control" id="editInputName" placeholder="Item name" required>
            </div>
            <div class="mb-3 required">
              <label for="editInputSlug" class="form-label banner-field-label">Link / Slug</label>
              <input type="text" class="form-control banner-field-control" id="editInputSlug" placeholder="item-link">
            </div>

            <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top">
              <button type="button" class="btn menu-outline-btn" id="cancelEdit">Cancel</button>
              <button type="submit" class="btn menu-primary-btn">
                <i class="ri-check-line"></i>
                <span>Save Item</span>
              </button>
            </div>
          </form>
        </div>

        <div class="col-lg-8 col-md-12">
          <div class="menu-builder-panel menu-tree-panel">
            <div class="menu-tree-header">
              <div class="menu-panel-header border-0 pb-0 mb-0">
                <span class="menu-panel-icon"><i class="ri-node-tree"></i></span>
                <div>
                  <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="menu-panel-title mb-0">Menu Structure</h5>
                    <span class="menu-count-badge" id="menuTopLevelCount">0 / 7 top-level</span>
                  </div>
                  <p class="menu-panel-subtitle mb-0">Drag items to reorder or nest up to 3 levels deep</p>
                </div>
              </div>

              <div class="menu-tree-tools">
                <button type="button" class="btn menu-outline-btn menu-tool-btn" id="expandAllMenuBtn" title="Expand all levels">
                  <i class="ri-add-box-line"></i>
                  <span>Expand</span>
                </button>
                <button type="button" class="btn menu-outline-btn menu-tool-btn" id="collapseAllMenuBtn" title="Collapse all levels">
                  <i class="ri-checkbox-indeterminate-line"></i>
                  <span>Collapse</span>
                </button>
              </div>
            </div>

            <div class="menu-limit-notice">
              <i class="ri-information-line"></i>
              <span>Only the top <strong>7</strong> top-level menus will be displayed on the storefront navigation.</span>
            </div>

            <div class="loading menu-loading-state">
              <span class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
              <span>Loading menu items...</span>
            </div>

            <div class="cf nestable-lists">
              <div class="dd" id="nestable">
                <ol class="dd-list"></ol>
              </div>
            </div>

            <div class="menu-empty-state d-none" id="menuEmptyState">
              <i class="ri-menu-line"></i>
              <p class="mb-0">No menu items yet. Add a custom link or category from the left panel.</p>
            </div>

            <div class="output-container menu-tree-footer">
              <textarea id="nestable-output" class="form-control" style="display: none"></textarea>
              <span class="menu-save-hint text-muted small">
                Remember to click <strong>Save Menu</strong> after rearranging or editing items.
              </span>
              <button id="save-menu" class="btn menu-primary-btn">
                <i class="ri-save-line"></i>
                <span>Save Menu</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </x-basic-card>
  </div>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/common/js/custom_input.js?v=' . time()) }}"></script>
  <script src="{{ asset('/public/common/js/nestable.min.js?v=' . time()) }}"></script>
  <script>
    $(() => {
      const $nestable = $('#nestable');
      const $output = $('#nestable-output');
      const $menuAdd = $('#menu-add');
      const $menuEditor = $('#menu-editor');
      const $editInputName = $('#editInputName');
      const $editInputSlug = $('#editInputSlug');
      const $currentEditName = $('#currentEditName');
      const $loading = $('.loading');
      let newIdCount = 1;
      let categoryList = {!! $categories !!};

      $('input[name="radioDefault"]').on('click', function() {
        const isCategory = this.id === 'radioCategory';
        $('#addCategoryContainer').toggle(isCategory);
        $('#addCustomContainer').toggle(!isCategory);
        $('#addInputName, #addInputSlug').prop('disabled', isCategory);
      });

      const refreshMenuSummary = () => {
        const topCount = $nestable.find('.dd-list').first().children('.dd-item').length;
        const $badge = $('#menuTopLevelCount');
        if ($badge.length) {
          $badge.text(`${topCount} / 7 top-level`);
          $badge.toggleClass('is-limit', topCount > 7);
        }
        const $empty = $('#menuEmptyState');
        if ($empty.length && !$loading.is(':visible')) {
          $empty.toggleClass('d-none', topCount > 0);
        }
      };

      const updateOutput = () => {
        if (window.JSON) {
          $output.val(JSON.stringify($nestable.nestable('serialize')));
          refreshMenuSummary();
        } else {
          swalNotify('Error', 'JSON not supported', 'error');
        }
      };

      const initNestable = () => {
        $nestable.nestable({
          maxDepth: 3
        }).on('change', updateOutput);
        $nestable.off('click', '.button-delete, .button-edit')
          .on('click', '.button-delete', e => deleteItem($(e.currentTarget).data('owner-id')))
          .on('click', '.button-edit', e => prepareEdit($(e.currentTarget).data('owner-id')));
        updateOutput();
      };

      const loadMenuItems = () => $.get("{{ route('admin.menu-builder.items') }}")
        .done(response => {
          $('#nestable > .dd-list').html(response);
          $loading.hide();
          initNestable();
        })
        .fail(xhr => {
          console.error('Load failed:', xhr.responseText);
          swalNotify('Error', 'Failed to load menu items', 'error');
          $loading.hide();
          refreshMenuSummary();
        });

      const deleteItem = ownerId => {
        const $target = $nestable.find(`[data-id="${ownerId}"]`);
        if (!$target.length) return console.error('Target not found:', ownerId);
        swalConfirm("Are you sure?", "This will delete sub-menu items too").then(
          result => result.isConfirmed && $target.fadeOut(() => $target.remove() && updateOutput())
        );
      };

      const prepareEdit = ownerId => {
        const $target = $nestable.find(`[data-id="${ownerId}"]`);
        $menuAdd.hide();
        $editInputName.val($target.data('name'));
        $editInputSlug.val($target.data('slug'));
        $currentEditName.text($target.data('name'));
        $menuEditor.data('owner-id', ownerId).fadeIn();
        const editorEl = document.getElementById('menu-editor');
        if (editorEl) editorEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      };

      const editItem = e => {
        e.preventDefault();
        const $target = $nestable.find(`[data-id="${$menuEditor.data('owner-id')}"]`);
        $target.data({
            name: $editInputName.val(),
            slug: $editInputSlug.val()
          })
          .find('> .dd-handle').text($editInputName.val());
        $menuEditor.hide();
        $menuAdd.show();
        updateOutput();
        swalNotify('Success', 'Menu item updated', 'success');
      };

      const addItem = e => {
        e.preventDefault();
        const isCustom = $('#radioCustom').is(':checked');
        $('#addInputName, #addInputSlug').prop('disabled', !isCustom);

        const topLevelItems = $nestable.find('.dd-list').first().children('.dd-item').length;
        if (topLevelItems >= 7) {
          swalNotify('Error', 'Only 7 top-level Menus will appear', 'error');
        }
        let newName, newSlug;
        if (isCustom) {
          newName = $('#addInputName').val().trim();
          newSlug = $('#addInputSlug').val().trim();
          if (!newName || !newSlug) return swalNotify('Error', 'Name and Link is required', 'error');
          if (isDuplicate(newName, newSlug)) return swalNotify('Error', 'Name and Slug must be unique', 'error');
        } else {
          const $selected = $('#parent_category option:selected');
          newName = cleanText($selected.text());
          newSlug = $selected.data('slug');
          if (!newSlug) return swalNotify('Error', 'Select a category', 'error');
          if (isDuplicate(newName, newSlug)) return swalNotify('Error', 'Name and Slug must be unique', 'error');
        }

        const findCategoryBySlug = (slug, categories) =>
          categories.reduce((found, cat) =>
            found || (cat.slug === slug ? cat : cat.children ? findCategoryBySlug(slug, cat.children) : null),
            null
          );

        const generateCategoryHtml = (category, isNew = true) => {
          const newId = `new-${newIdCount++}`;
          let html = `
            <li class="dd-item" data-id="${newId}" data-name="${category.title}" data-slug="${category.slug}" data-new="${isNew ? 1 : 0}" data-deleted="0">
              <div class="dd-handle">${category.title}</div>
              <span class="button-edit btn btn-success btn-sm" data-owner-id="${newId}"><i class="ri-pencil-line"></i></span>
              <span class="button-delete btn btn-danger btn-sm" data-owner-id="${newId}"><i class="ri-delete-bin-line"></i></span>
          `;
          if (category.children?.length) {
            html += '<ol class="dd-list">' + category.children.map(child => generateCategoryHtml(child, isNew))
              .join('') + '</ol>';
          }
          return html + '</li>';
        };

        const category = isCustom ? {
          title: newName,
          slug: newSlug,
          children: []
        } : findCategoryBySlug(newSlug, categoryList);
        if (!category) return swalNotify('Error', 'Category not found', 'error');

        $nestable.find('.dd-list').first().append(generateCategoryHtml(category));
        initNestable();
        $menuAdd[0].reset();
        if (!isCustom) $('#radioCategory').prop('checked', true).trigger('change');
        swalNotify('Success', 'Menu item added', 'success');
      };

      const cleanText = text => text.replace(/^[\s\u00a0]*-+[\s\u00a0]+/, '').replace(/\s*\(.*?\)\s*$/, '').trim();

      const isDuplicate = (name, slug) => {
        let isDuplicate = false;
        $nestable.find('.dd-item').each((_, item) => {
          const $item = $(item);
          if ($item.data('name') === name || $item.data('slug') === slug) {
            isDuplicate = true;
            return false;
          }
        });
        return isDuplicate;
      };

      const saveMenu = () => $.ajax({
        url: "{{ route('admin.menu-builder.save') }}",
        method: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          menu: JSON.stringify($nestable.nestable('serialize'))
        },
        success: () => {
          swalNotify('Success', 'Menu saved', 'success');
          loadMenuItems();
        },
        error: () => swalNotify('Error', 'Failed to save menu', 'error')
      });

      $('#cancelEdit').on('click', () => $menuEditor.hide() && $menuAdd.show());
      $('#expandAllMenuBtn').on('click', () => $nestable.nestable('expandAll'));
      $('#collapseAllMenuBtn').on('click', () => $nestable.nestable('collapseAll'));
      $menuEditor.on('submit', editItem);
      $menuAdd.on('submit', addItem);
      $('#save-menu').on('click', saveMenu);
      loadMenuItems();
    });
  </script>
@endsection
