<?php $__env->startSection('title', @$title ?? 'Verify Your Email'); ?>

<?php $__env->startPush('styles'); ?>
  <?php echo $__env->make('frontend.pages.user.auth.includes.auth-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
  <section class="living__signupwrap">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="inswrp">
            <div class="left">
              <?php
                $settings = json_decode($login_page_banner['settings'] ?? '{}', true);
                $imageName = $settings['image'] ?? '';
                $altText = $settings['alt_text'] ?? 'Verify Your Email';

                // Check if image exists, else use default
                $imagePath = !empty($imageName)
                    ? asset(config('defaults.banner_image_path') . $imageName)
                    : asset('public/frontend/assets/img/home/signup_popup_thumb.jpg');
              ?>

              <figure class="mb-0">
                <img src="<?php echo e($imagePath); ?>" alt="<?php echo e($altText); ?>" title="<?php echo e($altText); ?>" class="imageFit" />
              </figure>
            </div>

            
            <div class="commonforms otpField" id="verify-email-box">
              <div class="righthead">
                <h3 class="font25">Verify Your Email</h3>
                <p class="c--menuc">
                  We’ve sent a 6-digit verification code to <span id="otpSentTo" class="fw-bold text-dark"><?php echo e($email ?? session('otp_email')); ?></span>.
                  Please enter it below to activate your account.
                </p>
              </div>

              <?php if(session('error')): ?>
                <div class="alert alert-danger py-2 px-3 mb-3 font14" style="border-radius: 8px; font-size: 13.5px;">
                  <?php echo e(session('error')); ?>

                </div>
              <?php endif; ?>
              <?php if(session('success')): ?>
                <div class="alert alert-success py-2 px-3 mb-3 font14" style="border-radius: 8px; font-size: 13.5px;">
                  <?php echo e(session('success')); ?>

                </div>
              <?php endif; ?>

              <form class="allForm" id="otpVerifyForm" method="POST" action="<?php echo e(route('verifyotp')); ?>" autocomplete="off">
                <?php echo csrf_field(); ?>
                <div class="otpElement">
                  <div class="form-element">
                    <input name="otp[0]" id="otp1" inputmode="numeric" type="text" maxlength="1"
                      class="form-field text-center only-integers otp-input px-1" autocomplete="one-time-code" autofocus>
                  </div>
                  <div class="form-element">
                    <input name="otp[1]" id="otp2" inputmode="numeric" type="text" maxlength="1"
                      class="form-field text-center only-integers otp-input px-1">
                  </div>
                  <div class="form-element">
                    <input name="otp[2]" id="otp3" inputmode="numeric" type="text" maxlength="1"
                      class="form-field text-center only-integers otp-input px-1">
                  </div>
                  <div class="form-element">
                    <input name="otp[3]" id="otp4" inputmode="numeric" type="text" maxlength="1"
                      class="form-field text-center only-integers otp-input px-1">
                  </div>
                  <div class="form-element">
                    <input name="otp[4]" id="otp5" inputmode="numeric" type="text" maxlength="1"
                      class="form-field text-center only-integers otp-input px-1">
                  </div>
                  <div class="form-element">
                    <input name="otp[5]" id="otp6" inputmode="numeric" type="text" maxlength="1"
                      class="form-field text-center only-integers otp-input px-1">
                  </div>
                </div>
                <span id="otp-error" class="msg-error error text-center d-block mb-3" style="color: #ef4444; font-size: 13.5px; font-weight: 500;"></span>

                <button type="submit" id="verifyOtpBtn" class="btn btn-dark w-100 btn-auth-submit">Verify & Continue</button>
              </form>

              <div class="existing text-center">Didn't receive the code? 
                <a href="javascript:void(0);" id="resendOtpBtn" title="Resend Code">Resend Code</a>
                <span id="resendTimer" class="text-muted ms-1" style="display:none; font-size: 13.5px;"></span>
              </div>

              <div class="existing text-center mt-2" style="font-size: 13px;">
                Entered the wrong email? <a href="<?php echo e(route('register')); ?>" title="Back to Register">Register Again</a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="<?php echo e(asset('public/common/js/custom_input.js')); ?>"></script>
  <script>
    $(document).ready(function() {
      let resendCooldown = 60;
      let resendInterval = null;

      function startResendTimer(seconds = 60) {
        resendCooldown = seconds;
        $('#resendOtpBtn').css({ 'pointer-events': 'none', 'opacity': '0.5' });
        $('#resendTimer').show().text(`(${resendCooldown}s)`);
        clearInterval(resendInterval);
        resendInterval = setInterval(() => {
          resendCooldown--;
          if (resendCooldown > 0) {
            $('#resendTimer').text(`(${resendCooldown}s)`);
          } else {
            clearInterval(resendInterval);
            $('#resendTimer').hide();
            $('#resendOtpBtn').css({ 'pointer-events': 'auto', 'opacity': '1' });
          }
        }, 1000);
      }

      // Start initial 60s cooldown timer
      startResendTimer(60);

      // Focus first OTP field
      setTimeout(() => {
        $('#otp1').focus();
      }, 300);

      // OTP Inputs Navigation
      $('.otp-input').on('input', function() {
        let val = $(this).val().replace(/\D/g, '');
        $(this).val(val.slice(0, 1));
        if (val.length >= 1) {
          $(this).closest('.form-element').next().find('.otp-input').focus();
        }
        $('#otp-error').text('');
      });

      $('.otp-input').on('keydown', function(e) {
        if (e.key === 'Backspace' && !$(this).val()) {
          $(this).closest('.form-element').prev().find('.otp-input').focus();
        }
      });

      // OTP Paste Event
      $('.otp-input').on('paste', function(e) {
        e.preventDefault();
        let pastedData = (e.originalEvent.clipboardData || window.clipboardData).getData('text').trim();
        let digits = pastedData.replace(/\D/g, '').slice(0, 6);
        if (digits.length > 0) {
          $('.otp-input').each(function(index) {
            if (digits[index]) {
              $(this).val(digits[index]);
            }
          });
          let focusIndex = Math.min(digits.length, 6);
          if (focusIndex < 6) {
            $(`#otp${focusIndex + 1}`).focus();
          } else {
            $('#otp6').focus();
          }
        }
      });

      // OTP Resend
      $('#resendOtpBtn').on('click', function(e) {
        e.preventDefault();
        if (resendCooldown > 0) return;

        let email = $('#otpSentTo').text().trim() || "<?php echo e(session('otp_email')); ?>";
        let $btn = $(this);

        $.ajax({
          url: "<?php echo e(route('resendotp')); ?>",
          method: 'POST',
          data: {
            email: email,
            _token: "<?php echo e(csrf_token()); ?>"
          },
          beforeSend: function() {
            $btn.text('Sending...');
          },
          success: function(res) {
            $btn.text('Resend Code');
            if (res && res.success) {
              iziNotify("", res.message || 'Verification code resent successfully.', "success");
              startResendTimer(60);
            } else {
              iziNotify("Oops!", (res && res.message) ? res.message : 'Failed to resend code.', "error");
            }
          },
          error: function(xhr) {
            $btn.text('Resend Code');
            let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to resend code. Please try again.';
            iziNotify("Oops!", msg, "error");
          }
        });
      });

      // OTP Verification Submit
      $('#otpVerifyForm').on('submit', function(e) {
        e.preventDefault();

        let otp = '';
        $('.otp-input').each(function() {
          otp += $(this).val().trim();
        });

        if (otp.length !== 6) {
          $('#otp-error').text('Please enter the complete 6-digit verification code.');
          iziNotify("Oops!", 'Please enter the complete 6-digit verification code.', "error");
          return;
        }

        let $verifyBtn = $('#verifyOtpBtn');
        $.ajax({
          url: $(this).attr('action'),
          method: 'POST',
          data: {
            otp: otp,
            _token: "<?php echo e(csrf_token()); ?>"
          },
          beforeSend: function() {
            $verifyBtn.prop('disabled', true).text('Verifying...');
            $('#otp-error').text('');
          },
          success: function(res) {
            if (res && res.success) {
              iziNotify("", res.message || 'Account verified successfully! Redirecting...', "success");
              setTimeout(() => {
                window.location.href = res.redirect || "<?php echo e(route('category.list')); ?>";
              }, 800);
            } else {
              $verifyBtn.prop('disabled', false).text('Verify & Continue');
              let msg = (res && res.message) ? res.message : 'Invalid verification code. Please try again.';
              $('#otp-error').text(msg);
              iziNotify("Oops!", msg, "error");
            }
          },
          error: function(xhr) {
            $verifyBtn.prop('disabled', false).text('Verify & Continue');
            let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Verification failed. Please try again.';
            $('#otp-error').text(msg);
            iziNotify("Oops!", msg, "error");
          }
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/frontend/pages/user/auth/verify-email.blade.php ENDPATH**/ ?>