<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\HasImageUploadMessages;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNppPageContentRequest extends FormRequest
{
    use HasImageUploadMessages;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $missingRepeaters = [];

        foreach (array_keys(config('npp.settings_repeaters', [])) as $key) {
            if (! $this->has($key)) {
                $missingRepeaters[$key] = [];
            }
        }

        if ($missingRepeaters !== []) {
            $this->merge($missingRepeaters);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = [];
        $repeaters = config('npp.settings_repeaters', []);

        foreach (Setting::query()->where('group', 'npp_page')->get() as $item) {
            $key = $item->key;

            if ($item->type === 'repeater' && isset($repeaters[$key])) {
                $rules[$key] = ['present', 'array', 'max:100'];
                $allowedFields = array_column($repeaters[$key], 'key');
                $rules[$key . '.*'] = ['array:' . implode(',', $allowedFields)];

                foreach ($repeaters[$key] as $field) {
                    $fieldRule = match ($field['type']) {
                        'image' => ['nullable', 'string', 'max:500'],
                        'select' => ['nullable', 'string', 'in:' . implode(',', array_column($field['options'] ?? [], 'value'))],
                        'textarea' => ['nullable', 'string', 'max:5000'],
                        default => ['nullable', 'string', 'max:' . ($field['maxlength'] ?? 255)],
                    };
                    $rules[$key . '.*.' . $field['key']] = $fieldRule;
                }

                continue;
            }

            $max = match ($key) {
                'npp_meta_description' => 320,
                'npp_hero_description_html', 'npp_about_story_html', 'npp_policy_content_html' => 50000,
                default => $item->type === 'textarea' ? 10000 : 255,
            };

            $rules[$key] = ['nullable', 'string', 'max:' . $max];
        }

        $rules['npp_uploads'] = ['nullable', 'array'];
        $rules['npp_uploads.*'] = ['nullable', 'array'];
        $rules['npp_uploads.*.*'] = image_upload_file_rules(['nullable']);

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return array_merge(
            $this->imageUploadMessages('*'),
            [
                '*.max' => 'Nội dung vượt quá giới hạn cho phép.',
            ],
        );
    }
}
