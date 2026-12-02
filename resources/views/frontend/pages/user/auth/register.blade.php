@extends('frontend.layouts.app')

@section('title', @$title)

@push('styles')
  @include('frontend.pages.user.auth.includes.auth-styles')
@endpush

@section('content')
  <section class="living__signupwrap">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="inswrp">
            <div class="left">
              @php
                $settings = json_decode($login_page_banner['settings'] ?? '{}', true);
                $imageName = $settings['image'] ?? '';
                $altText = $settings['alt_text'] ?? 'Register';

                // Check if image exists, else use default
                $imagePath = !empty($imageName)
                    ? asset(config('defaults.banner_image_path') . $imageName)
                    : asset('public/frontend/assets/img/home/signup_popup_thumb.jpg');
              @endphp

              <figure class="mb-0">
                <img src="{{ $imagePath }}" alt="{{ $altText }}" title="{{ $altText }}" class="imageFit" />
              </figure>
            </div>

            {{-- Registration Form --}}
            <div class="commonforms" id="signup">
              <div class="righthead">
                <h3 class="font25">Let’s Get You Started!</h3>
                <p class="c--menuc">Register in seconds and start exploring amazing collections.</p>
              </div>

              @if (session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3 font14" style="border-radius: 8px; font-size: 13.5px;">
                  {{ session('error') }}
                </div>
              @endif
              @if (session('success'))
                <div class="alert alert-success py-2 px-3 mb-3 font14" style="border-radius: 8px; font-size: 13.5px;">
                  {{ session('success') }}
                </div>
              @endif

              <form id="registerForm" class="allForm" method="POST" action="{{ route('register') }}" autocomplete="off">
                @csrf

                <div class="row g-2">
                  <div class="col-sm-6">
                    <div class="form-element">
                      <label class="form-label" for="first_name">First Name <em>*</em></label>
                      <input name="first_name" id="first_name" type="text" class="form-field" placeholder="John" autocomplete="new-name" />
                      <i class="msg-error"></i>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-element">
                      <label class="form-label" for="last_name">Last Name</label>
                      <input name="last_name" id="last_name" type="text" class="form-field" placeholder="Doe" autocomplete="new-name" />
                      <i class="msg-error"></i>
                    </div>
                  </div>
                </div>

                <div class="form-element">
                  <label class="form-label" for="email">Email Address <em>*</em></label>
                  <input name="email" id="email" type="email" class="form-field" placeholder="name@example.com" autocomplete="new-email" />
                  <i class="msg-error"></i>
                </div>

                <div class="form-element">
                  <label class="form-label" for="phone">Phone Number</label>
                  <x-phone-number-frontend :required="false" :previousValue="''" :name="'phone'" :id="'phone'" />
                </div>

                <div class="form-element position-relative">
                  <label class="form-label" for="passwordInput">Password <em>*</em></label>
                  <input name="password" type="password" class="form-field password-element" id="passwordInput"
                    placeholder="Create a password" autocomplete="new-password" />
                  <span id="togglePassword">
                    <span class="material-symbols-outlined font25">
                      visibility
                    </span>
                  </span>
                  <i class="msg-error"></i>
                </div>

                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" checked id="flexCheckDefault">
                  <label class="form-check-label font14" for="flexCheckDefault">
                    By continuing, you agree to our <a href="{{ url('terms-of-use') }}" target="_blank">Terms of Use</a>
                    and <a href="{{ url('privacy-policy') }}" target="_blank">Privacy Policy</a>.
                  </label>
                </div>

                <button type="submit" class="btn btn-dark w-100 btn-auth-submit">Create Account</button>
              </form>

              <div class="existing text-center">Already have an account? <a href="{{ route('signuplogin') }}"
                  title="Log In">Log In</a></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    $('#togglePassword').on('click', function() {
      const input = $('#passwordInput');
      const span_icon = $(this).find('.material-symbols-outlined');

      if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        span_icon.text('visibility_off');
      } else {
        input.attr('type', 'password');
        span_icon.text('visibility');
      }
    });

    $.validator.addMethod("regex", function(value, element, pattern) {
      if (this.optional(element)) {
        return true;
      }
      return pattern.test(value);
    }, "Invalid format.");

    $(document).ready(function() {
      const registerForm = $('#registerForm');

      registerForm.validate({
        rules: {
          first_name: {
            required: true,
            minlength: 2,
            maxlength: 50,
            regex: /^[a-zA-Z.'\-\s]+$/
          },
          last_name: {
            minlength: 2,
            maxlength: 50,
            regex: /^[a-zA-Z.'\-\s]+$/
          },
          email: {
            required: true,
            regex: /^[\w\.\-]+@([\w\-]+\.)+[\w]{2,4}$/
          },
          phone: {
            maxlength: 20,
            validPhone: true,
          },
          password: {
            required: true,
            minlength: 6,
            maxlength: 20,
          }
        },
        messages: {
          first_name: {
            required: "Please enter your first name.",
            minlength: "First name must be at least 2 characters.",
            maxlength: "First name can be up to 50 characters.",
            regex: "First name may only contain letters, spaces, dots (.), apostrophes ('), and hyphens (-)."
          },
          last_name: {
            minlength: "Last name must be at least 2 characters.",
            maxlength: "Last name can be up to 50 characters.",
            regex: "Last name may only contain letters, spaces, dots (.), apostrophes ('), and hyphens (-)."
          },
          email: {
            required: "Email is required.",
            regex: "Please enter a valid email address."
          },
          phone: {
            maxlength: "Phone number must not exceed 20 characters.",
            validPhone: 'Please enter a valid phone number.',
          },
          password: {
            required: "Password is required.",
            minlength: "Password must be at least 6 characters.",
            maxlength: "Password cannot exceed 20 characters.",
          }
        },
        errorPlacement: function(error, element) {
          let errorContainer = element.closest('.phone-input-container');
          if (errorContainer.length) {
            errorContainer.find('.msg-error').text(error.text());
          }
          element.siblings('.msg-error').text(error.text());
        },
        highlight: function(element) {
          $(element).addClass('is-invalid');
        },
        unhighlight: function(element) {
          const $el = $(element);
          const $errorContainer = $el.closest('.phone-input-container');
          if ($errorContainer.length) {
            $errorContainer.find('.msg-error').text('');
          }
          $(element).removeClass('is-invalid');
          $(element).siblings('.msg-error').text('');
        }
      });

      $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        if (!registerForm.valid()) {
          return;
        }

        let form = $(this);
        let formData = form.serialize();

        if (!$('#flexCheckDefault').is(':checked')) {
          iziNotify("Oops!", 'Please agree to the Terms of Use and Privacy Policy.', "error");
          return;
        }

        $.ajax({
          url: form.attr('action'),
          method: 'POST',
          data: formData,
          beforeSend: function() {
            form.find('button[type="submit"]').prop('disabled', true).text('Sending OTP...');
            form.find('.form-field').removeClass('is-invalid');
            form.find('.msg-error').text('');
          },
          success: function(res) {
            form.find('button[type="submit"]').prop('disabled', false).text('Create Account');
            if (res && res.success) {
              iziNotify("", res.message || 'Account created! Redirecting to email verification...', "success");
              setTimeout(() => {
                window.location.href = res.redirect || "{{ route('verify-email') }}";
              }, 700);
            } else {
              iziNotify("Oops!", (res && res.message) ? res.message : 'Registration failed. Please check your details.', "error");
            }
          },
          error: function(xhr) {
            let response = xhr.responseJSON;
            let errors = (response && response.errors) ? response.errors : {};
            let message = (response && response.message) ? response.message : 'Something went wrong. Please try again.';

            // Show only the first error
            let firstField = Object.keys(errors)[0];
            if (firstField && errors[firstField][0]) {
              iziNotify("Oops!", errors[firstField][0], "error");
            } else {
              iziNotify("Oops!", message, "error");
            }

            for (let field in errors) {
              let input = form.find(`[name="${field}"]`);
              input.addClass('is-invalid');
              let errorContainer = input.closest('.phone-input-container');
              if (errorContainer.length) {
                errorContainer.find('.msg-error').text(errors[field][0]);
              } else {
                input.siblings('.msg-error').text(errors[field][0]);
              }
            }

            form.find('button[type="submit"]').prop('disabled', false).text('Create Account');
          }
        });
      });
    });
  </script>
@endpush
