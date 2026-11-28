<?php

namespace App\Http\Requests\Admin;

use App\Models\Policy;
use Illuminate\Foundation\Http\FormRequest;

class PolicyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tiêu đề chính sách.',
            'content.required' => 'Vui lòng nhập nội dung chính sách.',
        ];
    }

    /** @return array<string, string> */
    public function toModelData(): array
    {
        $policy = $this->route('policy');
        $policyId = $policy instanceof Policy ? $policy->id : null;

        return [
            'title' => $this->input('title'),
            'slug' => generate_unique_slug($this->input('title'), 'policies', $policyId),
            'content' => $this->input('content'),
        ];
    }
}
