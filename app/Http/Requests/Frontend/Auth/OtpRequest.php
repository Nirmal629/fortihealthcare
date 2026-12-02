<?php

namespace App\Http\Requests\Frontend\Auth;

use App\Http\Requests\BaseRequest;

class OtpRequest extends BaseRequest
{
  /**
   * Prepare the data for validation.
   */
  protected function prepareForValidation(): void
  {
    if (is_array($this->otp)) {
      $this->merge([
        'otp' => implode('', $this->otp),
      ]);
    }
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    return [
      'otp'       => 'required|digits:6',
    ];
  }

  public function messages(): array
  {
    return [
      'otp.required'        => __('validation.required', ['attribute' => 'OTP']),
      'otp.digits'          => 'OTP must be 6 digits.',
    ];
  }
}
