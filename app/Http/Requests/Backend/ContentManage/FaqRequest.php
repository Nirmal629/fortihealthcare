<?php

namespace App\Http\Requests\Backend\ContentManage;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Vinkla\Hashids\Facades\Hashids;

class FaqRequest extends BaseRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    if ($this->has('faq_category_id') && !empty($this->get('faq_category_id'))) {
      $this->merge(['faq_category_id' => Hashids::decode($this->get('faq_category_id'))[0] ?? null]);
    }
    return [
      'faq_category_id' => 'nullable|integer',
      'question' => 'required|string|max:255',
      'answer' => 'nullable|string|max:65535',
      'btn_text' => 'nullable|string|max:255',
      'btn_url' => 'nullable|url|max:255',
    ];
  }

  public function messages(): array
  {
    return [
      'question.required' => __('validation.required', ['attribute' => 'Question']),
      'question.max' => __('validation.max', ['attribute' => 'Question', 'max' => '255']),
      'answer.max' => __('validation.max', ['attribute' => 'Answer', 'max' => '65535']),
      'btn_text.max' => __('validation.max', ['attribute' => 'Button Text', 'max' => '255']),
      'btn_url.url' => __('validation.url', ['attribute' => 'Button Url']),
      'btn_url.max' => __('validation.max', ['attribute' => 'Button Url', 'max' => '255']),
    ];
  }
}
