<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateNppPageContentRequest;
use App\Models\Setting;
use App\Services\ImageUploadService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class NppPageContentController extends Controller
{
    /** @var list<array{title: string, description: string, keys: list<string>}> */
    private const SECTIONS = [
        [
            'title' => 'Liên hệ và SEO',
            'description' => 'Thông tin liên hệ dùng trên trang Nhà phân phối và mô tả hiển thị trên công cụ tìm kiếm.',
            'keys' => ['npp_address', 'npp_phone', 'npp_meta_title', 'npp_meta_description'],
        ],
        [
            'title' => 'Đầu trang',
            'description' => 'Tiêu đề, nội dung, nút kêu gọi và ảnh giới thiệu xưởng.',
            'keys' => [
                'npp_hero_label',
                'npp_hero_title',
                'npp_hero_description_html',
                'npp_hero_primary_button',
                'npp_hero_secondary_button',
                'npp_hero_images',
                'npp_hero_images_empty_message',
            ],
        ],
        [
            'title' => 'Giới thiệu và năng lực',
            'description' => 'Câu chuyện về xưởng, số liệu và các điểm nổi bật.',
            'keys' => [
                'npp_about_label',
                'npp_about_title',
                'npp_about_story_html',
                'npp_stats',
                'npp_trust_cards',
            ],
        ],
        [
            'title' => 'Quy trình sản xuất',
            'description' => 'Nội dung giới thiệu và các bước sản xuất.',
            'keys' => [
                'npp_process_label',
                'npp_process_title',
                'npp_process_steps',
                'npp_process_empty_message',
            ],
        ],
        [
            'title' => 'Danh mục sản phẩm',
            'description' => 'Tiêu đề, ghi chú; sản phẩm hiển thị được quản lý trong mục Sản phẩm.',
            'keys' => [
                'npp_products_label',
                'npp_products_title',
                'npp_products_empty_message',
                'npp_products_note',
            ],
        ],
        [
            'title' => 'Chứng nhận và pháp lý',
            'description' => 'Thông tin chứng nhận và thông tin pháp nhân của doanh nghiệp.',
            'keys' => [
                'npp_certifications_label',
                'npp_certifications_title',
                'npp_certifications',
                'npp_certifications_empty_message',
                'npp_legal_title',
                'npp_legal_company',
                'npp_legal_tax_id',
                'npp_legal_representative',
                'npp_legal_founded_year',
            ],
        ],
        [
            'title' => 'Vùng nguyên liệu',
            'description' => 'Nội dung và hình ảnh về nguồn gốc nguyên liệu.',
            'keys' => ['npp_materials_label', 'npp_materials_title', 'npp_materials', 'npp_materials_empty_message'],
        ],
        [
            'title' => 'Chính sách hợp tác',
            'description' => 'Nội dung chính sách và nút đăng ký tư vấn.',
            'keys' => ['npp_policy_title', 'npp_policy_content_html', 'npp_policy_button'],
        ],
        [
            'title' => 'Biểu mẫu đăng ký',
            'description' => 'Phần giới thiệu nằm phía trên biểu mẫu đăng ký Nhà phân phối.',
            'keys' => ['npp_registration_label', 'npp_registration_title', 'npp_registration_description'],
        ],
    ];

    public function edit(): View
    {
        $settings = Setting::query()->where('group', 'npp_page')->get()->keyBy('key');
        $repeaterFields = config('npp.settings_repeaters', []);

        $editorFallbacks = [
            'npp_hero_description_html' => 'npp_hero_description',
            'npp_about_story_html' => 'npp_about_story',
            'npp_policy_content_html' => 'npp_policy_content',
        ];

        return view('admin.npp-page.edit', [
            'sections' => self::SECTIONS,
            'settings' => $settings,
            'repeaterFields' => $repeaterFields,
            'editorFallbacks' => $editorFallbacks,
        ]);
    }

    public function update(
        UpdateNppPageContentRequest $request,
        SettingService $settings,
        ImageUploadService $uploader,
    ): RedirectResponse {
        $items = Setting::query()->where('group', 'npp_page')->get();
        $validated = $request->validated();
        $newUploads = [];
        $removedImages = [];

        foreach ($items as $item) {
            $key = $item->key;

            if (! array_key_exists($key, $validated)) {
                continue;
            }

            $value = $validated[$key];

            if ($item->type === 'repeater' && isset(config('npp.settings_repeaters')[$key])) {
                try {
                    $value = $this->prepareRepeater(
                        $request,
                        $item,
                        $value,
                        $uploader,
                        $newUploads,
                        $removedImages,
                    );
                } catch (RuntimeException $exception) {
                    $this->deleteUploads($uploader, $newUploads);

                    return back()->withErrors([$key => $exception->getMessage()])->withInput();
                } catch (ValidationException $exception) {
                    $this->deleteUploads($uploader, $newUploads);

                    throw $exception;
                }
            }

            $settings->set($key, $value ?? '', [
                'group' => $item->group,
                'type' => $item->type,
                'label' => $item->label,
            ]);
        }

        foreach (array_unique($removedImages) as $path) {
            $this->deleteImageIfUnreferenced($uploader, $path);
        }

        return back()->with('success', 'Đã cập nhật nội dung trang Nhà phân phối.');
    }

    /**
     * @param  list<array<string, string|null>>  $rows
     * @param  list<string>  $newUploads
     * @param  list<string>  $removedImages
     * @return list<array<string, string>>
     */
    private function prepareRepeater(
        Request $request,
        Setting $item,
        array $rows,
        ImageUploadService $uploader,
        array &$newUploads,
        array &$removedImages,
    ): array {
        $oldRows = json_decode((string) $item->value, true, 512, JSON_THROW_ON_ERROR);
        $allowedImages = array_values(array_filter(array_column($oldRows, 'image')));
        $fieldKeys = array_column(config('npp.settings_repeaters')[$item->key], 'key');
        $savedRows = [];

        foreach (array_values($rows) as $index => $submittedRow) {
            $row = array_intersect_key($submittedRow, array_flip($fieldKeys));
            $row = array_map(static fn ($value) => is_string($value) ? trim($value) : '', $row);
            $existingImage = $row['image'] ?? '';

            if (filled($existingImage) && ! in_array($existingImage, $allowedImages, true)) {
                throw ValidationException::withMessages([
                    $item->key . '.' . $index . '.image' => 'Ảnh không hợp lệ.',
                ]);
            }

            $file = $request->file('npp_uploads.' . $item->key . '.' . $index);
            if ($file instanceof UploadedFile) {
                $upload = $uploader->upload($file, 'uploads/npp/' . date('Y/m'));
                $row['image'] = $upload['path'];
                $newUploads[] = $upload['path'];
            }

            if (collect($row)->contains(static fn ($value) => filled($value))) {
                $savedRows[] = $row;
            }
        }

        foreach ($allowedImages as $oldImage) {
            if (! in_array($oldImage, array_column($savedRows, 'image'), true)) {
                $removedImages[] = $oldImage;
            }
        }

        return $savedRows;
    }

    /** @param list<string> $paths */
    private function deleteUploads(ImageUploadService $uploader, array $paths): void
    {
        foreach ($paths as $path) {
            $uploader->delete($path);
        }
    }

    private function deleteImageIfUnreferenced(ImageUploadService $uploader, string $path): void
    {
        if (Setting::query()->where('value', $path)->exists()) {
            return;
        }

        foreach (Setting::query()->where('type', 'repeater')->pluck('value') as $value) {
            $rows = json_decode((string) $value, true);
            if (is_array($rows) && in_array($path, array_column($rows, 'image'), true)) {
                return;
            }
        }

        $uploader->delete($path);
    }
}
