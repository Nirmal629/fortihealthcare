<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('/public/backend/assetss/select2/select2.min.css')); ?>" rel="stylesheet" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => $module->id ? [0, 2] : [0]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Breadcrumb::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $attributes = $__attributesOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__attributesOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal269900abaed345884ce342681cdc99f6)): ?>
<?php $component = $__componentOriginal269900abaed345884ce342681cdc99f6; ?>
<?php unset($__componentOriginal269900abaed345884ce342681cdc99f6); ?>
<?php endif; ?>
  <?php if (isset($component)) { $__componentOriginal010d7f86e3f33f397845e24b9949ed37 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal010d7f86e3f33f397845e24b9949ed37 = $attributes; } ?>
<?php $component = App\View\Components\FormCard::resolve(['formTitle' => $cardHeader,'backRoute' => route('admin.modules'),'formId' => 'moduleForm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\FormCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="row">
      <div class="col-md-3">
        <div class="mb-3 required">
          <label class="form-label">Name</label>
          <input class="form-control only-alphabet-numbers-symbols" type="text" name="modulename" id="modulename"
            value="<?php echo e($module->name); ?>">
          <div id="modulename-error-container"></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="mb-3 required">
          <label class="form-label">Icon </label>
          <?php if (isset($component)) { $__componentOriginal48a4623e0c6540ae16fcf2bda7f81676 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal48a4623e0c6540ae16fcf2bda7f81676 = $attributes; } ?>
<?php $component = App\View\Components\RemixIconSelect::resolve(['name' => 'moduleicon','id' => 'moduleicon','selected' => ''.e($module->icon).''] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('remix-icon-select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\RemixIconSelect::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal48a4623e0c6540ae16fcf2bda7f81676)): ?>
<?php $attributes = $__attributesOriginal48a4623e0c6540ae16fcf2bda7f81676; ?>
<?php unset($__attributesOriginal48a4623e0c6540ae16fcf2bda7f81676); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal48a4623e0c6540ae16fcf2bda7f81676)): ?>
<?php $component = $__componentOriginal48a4623e0c6540ae16fcf2bda7f81676; ?>
<?php unset($__componentOriginal48a4623e0c6540ae16fcf2bda7f81676); ?>
<?php endif; ?>
          <div id="moduleicon-error-container"></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="mb-3 required">
          <label class="form-label">Sequence </label>
          <input class="form-control only-integers" type="text" name="modulesequence" id="modulesequence"
            value="<?php echo e($module->sequence ?? 1); ?>">
          <div id="modulesequence-error-container"></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="mb-3 required">
          <label class="form-label">Status </label>
          <select name="status" id="div_status" class="form-select">
            <option value="1" <?php echo e($module->status === 1 ? 'selected' : ''); ?>>Active</option>
            <option value="0" <?php echo e($module->status === 0 ? 'selected' : ''); ?>>Inactive</option>
          </select>
        </div>
      </div>
      <div class="col-md-12">
        <div class="mb-3">
          <label for="password" class="form-label">Description </label>
          <textarea class="form-control" rows="3" name="description" id="description"> <?php echo e($module->description); ?></textarea>
        </div>
      </div>
    </div>
   <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal010d7f86e3f33f397845e24b9949ed37)): ?>
<?php $attributes = $__attributesOriginal010d7f86e3f33f397845e24b9949ed37; ?>
<?php unset($__attributesOriginal010d7f86e3f33f397845e24b9949ed37); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal010d7f86e3f33f397845e24b9949ed37)): ?>
<?php $component = $__componentOriginal010d7f86e3f33f397845e24b9949ed37; ?>
<?php unset($__componentOriginal010d7f86e3f33f397845e24b9949ed37); ?>
<?php endif; ?>
  <!-- end row -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/js/jquery.validate.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/common/js/custom_input.js?v=1' . time())); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/select2/select2.min.js')); ?>"></script>
  <script>
    $(document).ready(function() {
      $('#moduleForm').validate({
        rules: {
          modulename: {
            required: true,
            minlength: 3
          },
          modulesequence: {
            required: true,
            number: true,
            min: 1,
            max: 127
          },
          moduleicon: {
            required: true
          },
          status: {
            required: true
          }
        },
        messages: {
          modulename: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Name'])); ?>",
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'Name', 'min' => 3])); ?>"
          },
          modulesequence: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Sequence'])); ?>",
            number: "<?php echo e(__('validation.numeric', ['attribute' => 'Sequence'])); ?>",
            min: "<?php echo e(__('validation.minvalue', ['attribute' => 'Sequence', 'min' => 1])); ?>",
            max: "<?php echo e(__('validation.maxvalue', ['attribute' => 'Sequence', 'max' => 127])); ?>"
          },
          moduleicon: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Icon'])); ?>"
          },
          status: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Status'])); ?>"
          }
        },
        errorElement: "div",
        errorPlacement: function(error, element) {
          let errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            error.appendTo(errorContainer);
          } else {
            error.insertAfter(element); // Fallback
          }
        },
        highlight: function(element) {
          $(element).addClass("is-invalid").removeClass("is-valid");
        },
        unhighlight: function(element) {
          $(element).removeClass("is-invalid").addClass("is-valid");
        },
        submitHandler: function(form) {
          let formID = '<?php echo e(Hashids::encode($module->id ?? '')); ?>'
          let url = "<?php echo e(route('admin.modules.store')); ?>"
          if (formID)
            url = `<?php echo e(route('admin.modules.update', ':id')); ?>`.replace(':id', formID);

          $.ajax({
            type: "POST",
            url: url,
            data: $('#moduleForm').serialize(),
            success: function(response) {
              if (response.success) {
                $('.is-valid').removeClass('is-valid');
                if (!formID) {
                  $('#moduleForm')[0].reset();
                  $('#moduleicon').val(null).trigger('change');
                }
                swalNotify("Success!", response.message, "success");
              } else {
                swalNotify("Oops!", response.message, "error");
              }
            },
            error: function(error) {
              swalNotify("Error!", error.responseJSON.message, "error");
            }
          })
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/backend/pages/system/module/form.blade.php ENDPATH**/ ?>