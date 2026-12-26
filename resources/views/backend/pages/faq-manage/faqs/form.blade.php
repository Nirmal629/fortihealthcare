@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="$faq->id ? [1] : []" />
  <div class="faq-form-page">
    <x-form-card :formTitle="$cardHeader" :backRoute="route('admin.faqs')" :formId="'faqForm'">
      <div class="faq-form-grid">
        <div class="row g-3">
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="question" class="form-label faq-field-label mb-0">
                Question <span class="text-danger">*</span>
              </label>
              <span class="faq-char-counter" id="questionCharCount">{{ strlen($faq->question ?? '') }} / 255</span>
            </div>
            <input type="text" name="question" id="question" maxlength="255"
              class="form-control faq-field-control"
              placeholder="e.g. How long does order delivery take?"
              value="{{ $faq->question ?? '' }}">
            <div id="question-error-container"></div>
          </div>

          <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="answer" class="form-label faq-field-label mb-0">
                Answer <span class="text-danger">*</span>
              </label>
              <span class="faq-field-hint">Displayed when the customer expands this FAQ</span>
            </div>
            <textarea name="answer" id="answer" class="form-control faq-field-control faq-textarea" rows="4"
              placeholder="Write a clear, helpful answer..." required>{{ $faq->answer ?? '' }}</textarea>
            <div id="answer-error-container"></div>
          </div>

          <div class="col-md-6">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="btn_text" class="form-label faq-field-label mb-0">Button Text</label>
              <span class="faq-optional-tag">Optional</span>
            </div>
            <div class="input-group faq-input-group">
              <span class="input-group-text"><i class="ri-cursor-line"></i></span>
              <input type="text" name="btn_text" id="btn_text" maxlength="255"
                class="form-control faq-field-control"
                placeholder="e.g. Track Your Order" value="{{ $faq->btn_text ?? '' }}">
            </div>
            <div id="btn_text-error-container"></div>
          </div>

          <div class="col-md-6">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="btn_url" class="form-label faq-field-label mb-0">Button Url</label>
              <span class="faq-optional-tag">Optional</span>
            </div>
            <div class="input-group faq-input-group">
              <span class="input-group-text"><i class="ri-external-link-line"></i></span>
              <input type="url" name="btn_url" id="btn_url" maxlength="255"
                class="form-control faq-field-control"
                placeholder="https://example.com/track-order" value="{{ $faq->btn_url ?? '' }}">
            </div>
            <div id="btn_url-error-container"></div>
          </div>
        </div>
      </div>
    </x-form-card>
  </div>
@endsection

@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('/public/common/js/custom_input.js?v=1' . time()) }}"></script>
  <script>
    $(document).ready(function() {
      let formID = `{{ Hashids::encode($faq->id ?? '') }}`;
      const $questionInput = $('#question');
      const $questionCounter = $('#questionCharCount');

      function updateQuestionCounter() {
        const len = ($questionInput.val() || '').length;
        $questionCounter.text(`${len} / 255`);
      }

      $questionInput.on('input', updateQuestionCounter);
      updateQuestionCounter();

      $('#faqForm').validate({
        rules: {
          question: {
            required: true,
            maxlength: 255
          },
          answer: {
            required: true
          },
          btn_text: {
            maxlength: 255
          },
          btn_url: {
            url: true,
            maxlength: 255
          }
        },
        messages: {
          question: {
            required: "{{ __('validation.required', ['attribute' => 'Question']) }}",
            maxlength: "{{ __('validation.max', ['attribute' => 'Question', 'max' => '255']) }}"
          },
          answer: {
            required: "{{ __('validation.required', ['attribute' => 'Answer']) }}"
          },
          btn_text: {
            maxlength: "{{ __('validation.max', ['attribute' => 'Button Text', 'max' => '255']) }}"
          },
          btn_url: {
            url: "{{ __('validation.url', ['attribute' => 'Button Url']) }}",
            maxlength: "{{ __('validation.max', ['attribute' => 'Button Url', 'max' => '255']) }}"
          }
        },
        errorElement: "div",
        errorPlacement: function(error, element) {
          let errorContainer = $(`#${element.attr('id')}-error-container`);
          if (errorContainer.length) {
            error.appendTo(errorContainer);
          } else {
            error.insertAfter(element);
          }
        },
        highlight: function(element) {
          $(element).addClass("is-invalid").removeClass("is-valid");
        },
        unhighlight: function(element) {
          $(element).removeClass("is-invalid").addClass("is-valid");
        },
        submitHandler: function(form) {
          let url = "{{ route('admin.faqs.store') }}";
          if (formID) {
            url = `{{ route('admin.faqs.update', ':id') }}`.replace(':id', formID);
          }
          let formData = new FormData(form);
          $.ajax({
            type: "POST",
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
              if (response.success) {
                swalNotify("Success!", response.message, "success");
                $(form).find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
                setTimeout(function() {
                  window.location.href = "{{ route('admin.faqs') }}";
                }, 700);
              } else {
                swalNotify("Oops!", response.message, "error");
              }
            },
            error: function(error) {
              const msg = error?.responseJSON?.message || "Something went wrong.";
              swalNotify("Error!", msg, "error");
            }
          });
        }
      });
    });
  </script>
@endsection
