<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\HasImageUploadMessages;
use App\Models\Setting;
use App\Rules\ValidGoogleMapsEmbed;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    use HasImageUploadMessages;

    /** @var list<string> */
    private const URL_KEYS = [
        'google_maps_url',
        'zalo',
        'facebook',
        'messenger',
        'youtube',
        'tiktok',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = [];

        foreach (Setting::query()->where('group', '!=', 'npp_page')->get() as $item) {
            $key = $item->key;

            if ($item->type === 'image') {
                $rules[$key] = image_upload_file_rules(['nullable']);
                continue;
            }

            if ($item->type === 'repeater' && $key === 'home_stats') {
                $rules[$key] = ['required', 'array'];
                $rules[$key . '.*'] = ['required', 'array'];
                $rules[$key . '.*.value'] = ['required', 'integer', 'min:0', 'max:999999999'];
                $rules[$key . '.*.suffix'] = ['nullable', 'string', 'max:30'];
                $rules[$key . '.*.label'] = ['required', 'string', 'max:255'];
                continue;
            }

            if ($item->type === 'repeater' && $key === 'about_page_core_values') {
                $rules[$key] = ['required', 'array', 'min:1'];
                $rules[$key . '.*'] = ['required', 'array'];
                $rules[$key . '.*.title'] = ['required', 'string', 'max:255'];
                $rules[$key . '.*.description'] = ['nullable', 'string', 'max:5000'];
                $rules[$key . '.*.icon'] = ['required', 'string', 'in:shield,heart,globe,leaf,star,check,users,sprout,sun'];
                continue;
            }

            if ($key === 'google_maps_embed') {
                $rules[$key] = ['nullable', 'string', 'max:10000', new ValidGoogleMapsEmbed];
                continue;
            }

            if (in_array($key, self::URL_KEYS, true)) {
                $rules[$key] = ['nullable', 'string', 'max:500', 'url'];
                continue;
            }

            if ($key === 'email') {
                $rules[$key] = ['nullable', 'email', 'max:255'];
                continue;
            }

            if ($key === 'phone') {
                $rules[$key] = ['nullable', 'string', 'max:20'];
                continue;
            }

            if ($key === 'google_site_verification') {
                $rules[$key] = ['nullable', 'string', 'max:255'];
                continue;
            }

            $rules[$key] = match ($item->type) {
                'textarea' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return array_merge(
            $this->imageUploadMessages('*'),
            [
                '*.url' => 'URL không hợp lệ.',
                '*.email' => 'Email không hợp lệ.',
                '*.max' => 'Giá trị vượt quá giới hạn cho phép.',
                'home_stats.*.value.required' => 'Vui lòng nhập số liệu cho từng ô.',
                'home_stats.*.value.integer' => 'Số liệu phải là số nguyên.',
                'home_stats.*.label.required' => 'Vui lòng nhập nhãn cho từng ô số liệu.',
                'about_page_core_values.required' => 'Vui lòng giữ ít nhất một giá trị cốt lõi.',
                'about_page_core_values.min' => 'Vui lòng giữ ít nhất một giá trị cốt lõi.',
                'about_page_core_values.*.title.required' => 'Vui lòng nhập tiêu đề cho từng giá trị cốt lõi.',
                'about_page_core_values.*.icon.in' => 'Vui lòng chọn icon hợp lệ.',
            ],
        );
    }
}
