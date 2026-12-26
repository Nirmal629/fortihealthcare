<?php $__env->startSection('content'); ?>
  <?php if (isset($component)) { $__componentOriginal269900abaed345884ce342681cdc99f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal269900abaed345884ce342681cdc99f6 = $attributes; } ?>
<?php $component = App\View\Components\Breadcrumb::resolve(['pageTitle' => $pageTitle,'skipLevels' => $customer->id ? [1] : []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
  <div class="faq-form-page">
    <?php if (isset($component)) { $__componentOriginal010d7f86e3f33f397845e24b9949ed37 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal010d7f86e3f33f397845e24b9949ed37 = $attributes; } ?>
<?php $component = App\View\Components\FormCard::resolve(['formTitle' => $cardHeader,'backRoute' => route('admin.customers'),'formId' => 'customerForm'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\FormCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
      <div class="faq-form-grid">
        <div class="row g-3">
          <div class="col-md-4">
            <div class="required">
              <label for="firstname" class="form-label faq-field-label mb-1">First Name</label>
              <input class="form-control faq-field-control only-alphabet-symbols" type="text" name="firstname" id="firstname"
                placeholder="e.g. John"
                value="<?php echo e($customer->first_name); ?>">
              <div id="firstname-error-container"></div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="not-required">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label for="lastname" class="form-label faq-field-label mb-0">Last Name</label>
                <span class="faq-optional-tag">Optional</span>
              </div>
              <input class="form-control faq-field-control only-alphabet-symbols" type="text" name="lastname" id="lastname"
                placeholder="e.g. Doe"
                value="<?php echo e($customer->last_name); ?>">
              <div id="lastname-error-container"></div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="required">
              <label for="customeremail" class="form-label faq-field-label mb-1">Email</label>
              <input class="form-control faq-field-control" type="email" name="customeremail" id="customeremail"
                placeholder="e.g. john@example.com"
                value="<?php echo e($customer->email); ?>" <?php echo e($customer->id ? 'readonly' : ''); ?>>
              <div id="customeremail-error-container"></div>
            </div>
          </div>

          <div class="col-md-6">
            <?php if (isset($component)) { $__componentOriginal3d68ecf3e28393b1ba3bad4e4abaef06 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3d68ecf3e28393b1ba3bad4e4abaef06 = $attributes; } ?>
<?php $component = App\View\Components\PhoneNumber::resolve(['required' => false,'previousValue' => $customer->phone,'name' => 'customerphone','id' => 'customerphone'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('phone-number'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\PhoneNumber::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3d68ecf3e28393b1ba3bad4e4abaef06)): ?>
<?php $attributes = $__attributesOriginal3d68ecf3e28393b1ba3bad4e4abaef06; ?>
<?php unset($__attributesOriginal3d68ecf3e28393b1ba3bad4e4abaef06); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3d68ecf3e28393b1ba3bad4e4abaef06)): ?>
<?php $component = $__componentOriginal3d68ecf3e28393b1ba3bad4e4abaef06; ?>
<?php unset($__componentOriginal3d68ecf3e28393b1ba3bad4e4abaef06); ?>
<?php endif; ?>
          </div>

          <div class="col-md-6">
            <div class="required">
              <label for="div_status" class="form-label faq-field-label mb-1">Status</label>
              <select name="status" id="div_status" class="form-select faq-field-control">
                <option value="1" <?php echo e(($customer->status ?? 1) === 1 ? 'selected' : ''); ?>>Active</option>
                <option value="2" <?php echo e($customer->status === 2 ? 'selected' : ''); ?>>Revoked</option>
              </select>
            </div>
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
  </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/js/jquery.validate.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/select2/select2.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/common/js/custom_input.js?v=1' . time())); ?>"></script>
  <script>
    $(document).ready(function() {

      $('#customerForm').validate({
        ignore: [],
        rules: {
          firstname: {
            required: true,
            minlength: 3,
            maxlength: 100
          },
          middlename: {
            required: false,
            maxlength: 100
          },
          lastname: {
            required: false,
            maxlength: 100
          },
          customeremail: {
            required: true,
            email: true,
            maxlength: 100
          },
          customerphone: {
            validPhone: true // Custom validation method from PhoneNumber Component
          }
        },
        messages: {
          firstname: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'First Name'])); ?>",
            minlength: "<?php echo e(__('validation.minlength', ['attribute' => 'First Name', 'min' => 3])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'First Name', 'max' => 100])); ?>"
          },
          middlename: {
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Middle Name', 'max' => 100])); ?>"
          },
          lastname: {
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Last Name', 'max' => 100])); ?>"
          },
          customeremail: {
            required: "<?php echo e(__('validation.required', ['attribute' => 'Email'])); ?>",
            email: "<?php echo e(__('validation.invalid', ['attribute' => 'Email Format'])); ?>",
            maxlength: "<?php echo e(__('validation.maxlength', ['attribute' => 'Email', 'max' => 100])); ?>"
          },
          customerphone: {
            minlength: "<?php echo e(__('validation.mindigits', ['attribute' => 'Phone', 'min' => 10])); ?>"
          }
        },
        errorElement: "div",
        errorPlacement: function(error, element) {
          let errorContainer = $(`#${element.attr('id')}-error-container`);
          // Check if element is a Select2
          if (element.hasClass("select2-hidden-accessible")) {
            let select2Container = element.next(".select2-container");

            if (errorContainer.length) {
              error.appendTo(errorContainer);
            } else {
              error.insertAfter(select2Container); // Place after Select2 container
            }
          } else {
            if (errorContainer.length) {
              error.appendTo(errorContainer);
            } else {
              error.insertAfter(element); // Fallback for other elements
            }
          }
        },
        highlight: function(element) {
          // Add is-invalid for Select2
          if ($(element).hasClass("select2-hidden-accessible")) {
            $(element).next(".select2-container").addClass("is-invalid").removeClass("is-valid");
          } else {
            $(element).addClass("is-invalid").removeClass("is-valid");
          }
        },
        unhighlight: function(element) {
          // Remove is-invalid for Select2
          if ($(element).hasClass("select2-hidden-accessible")) {
            $(element).next(".select2-container").removeClass("is-invalid").addClass("is-valid");
          } else {
            $(element).removeClass("is-invalid").addClass("is-valid");
          }
        },
        submitHandler: function(form) {
          let formID = "<?php echo e(Hashids::encode($customer->id ?? '')); ?>"
          let url = "<?php echo e(route('admin.customers.store')); ?>"
          if (formID)
            url = `<?php echo e(route('admin.customers.update', ':id')); ?>`.replace(':id', formID);
          $.ajax({
            type: "POST",
            url: url,
            data: $('#customerForm').serialize(),
            success: function(response) {
              if (response.success) {
                $(form).find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
                swalNotify("Success!", response.message, "success");
                if (!formID) {
                  form.reset();
                  setTimeout(function() {
                    window.location.href = "<?php echo e(route('admin.customers')); ?>";
                  }, 700);
                }
              } else {
                swalNotify("Oops!", response.message, "error");
              }
            },
            error: function(error) {
              const errors = error?.responseJSON?.errors;
              if (errors && typeof errors === "object") {
                const firstMsg = Object.values(errors).flat()[0];
                if (firstMsg) {
                  swalNotify("Error!", firstMsg, "error");
                  return;
                }
              }
              const msg = error?.responseJSON?.message || "Something went wrong.";
              swalNotify("Error!", msg, "error");
            }
          })
        }
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/backend/pages/order-manage/customers/form.blade.php ENDPATH**/ ?>