<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\Setting;
use App\Services\ImageUploadService;
use App\Services\SettingService;
use App\Support\GoogleMapsEmbedSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use RuntimeException;

class SettingController extends Controller
{
    /** @var list<string> */
    private const GROUP_ORDER = [
        'general',
        'banner',
        'home_stats',
        'home_about',
        'about_page',
        'product_detail',
        'contact',
        'social',
        'seo',
    ];

    /** @var array<string, list<string>> */
    private const GROUP_KEY_ORDER = [
        'seo' => [
            'google_site_verification',
            'about_meta_description',
            'contact_meta_description',
        ],
        'contact' => [
            'company_name',
            'phone',
            'email',
            'address',
            'google_maps_url',
            'google_maps_embed',
        ],
        'social' => [
            'zalo',
            'facebook',
            'messenger',
            'youtube',
            'tiktok',
        ],
        'banner' => [
            'hero_desktop',
            'hero_mobile',
        ],
        'home_stats' => [
            'home_stats',
        ],
        'home_about' => [
            'home_about_eyebrow',
            'home_about_kicker',
            'home_about_title',
            'home_about_description',
            'home_about_commitments',
            'home_about_badge_value',
            'home_about_badge_label',
            'home_about_button_text',
            'about_main',
            'about_small',
        ],
        'about_page' => [
            'about_page_hero_eyebrow',
            'about_page_hero_title',
            'about_page_hero_image',
            'about_page_mission_title',
            'about_page_mission_description',
            'about_page_mission_image',
            'about_page_values_title',
            'about_page_core_values',
        ],
        'product_detail' => [
            'product_commitments_title',
            'product_commitments_items',
        ],
    ];

    /** @var array<string, string> */
    private const GROUP_LABELS = [
        'general' => 'Chung',
        'seo' => 'SEO',
        'contact' => 'Contact',
        'social' => 'Social',
        'banner' => 'Banner',
        'home_stats' => 'Trang chủ — Số liệu',
        'home_about' => 'Trang chủ — Về chúng tôi',
        'about_page' => 'Trang — Về chúng tôi',
        'product_detail' => 'Chi tiết sản phẩm — Cam kết',
    ];

    /** @var array<string, int> 1 = nửa cột, 2 = full width trên md */
    private const FIELD_COL_SPAN = [
        'name' => 1,
        'tagline' => 2,
        'google_site_verification' => 2,
        'about_meta_description' => 2,
        'contact_meta_description' => 2,
        'company_name' => 2,
        'phone' => 1,
        'email' => 1,
        'address' => 2,
        'google_maps_url' => 2,
        'google_maps_embed' => 2,
        'zalo' => 1,
        'facebook' => 1,
        'messenger' => 1,
        'youtube' => 1,
        'tiktok' => 1,
        'hero_desktop' => 1,
        'hero_mobile' => 1,
        'about_main' => 1,
        'about_small' => 1,
        'home_about_eyebrow' => 1,
        'home_about_kicker' => 1,
        'home_about_title' => 2,
        'home_about_description' => 2,
        'home_about_commitments' => 2,
        'home_about_badge_value' => 1,
        'home_about_badge_label' => 1,
        'home_about_button_text' => 1,
        'about_page_hero_eyebrow' => 2,
        'about_page_hero_title' => 2,
        'about_page_hero_image' => 1,
        'about_page_mission_title' => 2,
        'about_page_mission_description' => 2,
        'about_page_mission_image' => 1,
        'about_page_values_title' => 2,
        'about_page_core_values' => 2,
        'home_stats' => 2,
        'product_commitments_title' => 2,
        'product_commitments_items' => 2,
    ];

    public function edit(SettingService $settings): View
    {
        $groups = Setting::query()
            ->where('group', '!=', 'npp_page')
            ->orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        foreach (self::GROUP_KEY_ORDER as $group => $keys) {
            if (! $groups->has($group)) {
                continue;
            }

            $groups[$group] = $groups[$group]
                ->sortBy(fn (Setting $item) => array_search($item->key, $keys, true) !== false
                    ? array_search($item->key, $keys, true)
                    : 999)
                ->values();
        }

        $groups = $groups->sortBy(fn ($items, $group) => ($index = array_search($group, self::GROUP_ORDER, true)) !== false
            ? $index
            : 999);

        $groupLabels = self::GROUP_LABELS;
        $fieldColSpan = self::FIELD_COL_SPAN;
        return view('admin.settings.edit', compact('groups', 'groupLabels', 'fieldColSpan'));
    }

    public function update(UpdateSettingRequest $request, SettingService $settings, ImageUploadService $uploader): RedirectResponse
    {
        $items = Setting::query()->get();
        $validated = $request->validated();

        foreach ($items as $item) {
            $key = $item->key;

            if ($item->type === 'image') {
                $existingField = 'existing_' . $key;

                try {
                    if ($request->hasFile($key)) {
                        $folder = 'uploads/settings/' . date('Y/m');
                        $result = $this->uploadSettingImage($uploader, $request->file($key), $folder, $key);
                        $settings->set($key, $result['path']);
                        $this->deleteSettingImageIfUnreferenced($uploader, $item->value);
                    } elseif ($request->filled($existingField)) {
                        resolve_kept_upload_path(
                            $request->input($existingField),
                            $item->value,
                            'uploads/settings',
                            $key,
                        );
                    } elseif ($item->value) {
                        $oldPath = $item->value;
                        $settings->set($key, '');
                        $this->deleteSettingImageIfUnreferenced($uploader, $oldPath);
                    }
                } catch (RuntimeException $e) {
                    return back()->withErrors([$key => $e->getMessage()])->withInput();
                }

                continue;
            }

            if (! array_key_exists($key, $validated)) {
                continue;
            }

            $value = $validated[$key];

            if ($key === 'google_maps_embed') {
                $value = GoogleMapsEmbedSanitizer::sanitize($value);
            }

            $settings->set($key, $value ?? '');
        }

        return back()->with('success', 'Cập nhật cài đặt thành công.');
    }

    private function uploadSettingImage(ImageUploadService $uploader, UploadedFile $file, string $folder, string $key): array
    {
        $heroMaxWidth = match ($key) {
            'hero_desktop' => (int) config('media.hero_desktop_max_width', 1920),
            'hero_mobile' => (int) config('media.hero_mobile_max_width', 768),
            default => null,
        };

        if ($heroMaxWidth !== null) {
            return $uploader->upload($file, $folder, null, $heroMaxWidth);
        }

        return $uploader->upload($file, $folder);
    }

    private function deleteSettingImageIfUnreferenced(ImageUploadService $uploader, ?string $path): void
    {
        if ($path === null || $path === '' || Setting::query()->where('value', $path)->exists()) {
            return;
        }

        $uploader->delete($path);
    }
}
