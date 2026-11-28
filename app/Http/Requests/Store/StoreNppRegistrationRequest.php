<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNppRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:255'],
            'province' => ['required', 'string', Rule::in(config('npp.provinces'))],
            'sales_channel' => ['required', 'string', Rule::in(config('npp.sales_channels'))],
            'need' => ['required', 'string', Rule::in(config('npp.needs'))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'phone.required' => 'Vui lòng nhập số điện thoại hoặc Zalo.',
            'province.required' => 'Vui lòng chọn khu vực phân phối.',
            'province.in' => 'Tỉnh/thành không hợp lệ.',
            'sales_channel.required' => 'Vui lòng chọn kênh bán chính.',
            'sales_channel.in' => 'Kênh bán không hợp lệ.',
            'need.required' => 'Vui lòng chọn nhu cầu hợp tác.',
            'need.in' => 'Nhu cầu hợp tác không hợp lệ.',
        ];
    }
}
