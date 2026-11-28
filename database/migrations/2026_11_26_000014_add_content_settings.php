<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $siteName = trim((string) DB::table('settings')->where('key', 'name')->value('value'));
        if ($siteName === '') {
            $siteName = 'Nông Sản TTC';
        }

        $settings = [
            ['home_about_eyebrow', 'home_about', 'Về chúng tôi', 'Nhãn phía trên', 'text'],
            ['home_about_kicker', 'home_about', 'Câu chuyện của chúng tôi', 'Dòng phụ', 'text'],
            ['home_about_title', 'home_about', 'Hành trình nông sản sạch', 'Tiêu đề', 'text'],
            [
                'home_about_description',
                'home_about',
                "MIVI FOOD ra đời từ niềm tin rằng mỗi gia đình Việt đều xứng đáng được thưởng thức nông sản an toàn, đậm đà hương vị quê nhà.\n\nHợp tác trực tiếp với hộ nông dân — kiểm soát chất lượng từ thu hoạch đến đóng gói và vận chuyển.",
                'Nội dung mô tả (mỗi đoạn cách nhau bằng dòng trống)',
                'textarea',
            ],
            [
                'home_about_commitments',
                'home_about',
                "Chứng nhận VSATTP & OCOP\nThu hoạch trong 24h\nĐóng gói chuẩn quốc tế",
                'Danh sách cam kết (mỗi dòng là một mục; có thể thêm tùy ý)',
                'textarea',
            ],
            ['home_about_badge_value', 'home_about', '100%', 'Giá trị huy hiệu', 'text'],
            ['home_about_badge_label', 'home_about', 'Nguồn gốc rõ ràng', 'Nội dung huy hiệu', 'text'],
            ['home_about_button_text', 'home_about', 'Tìm hiểu thêm', 'Chữ trên nút', 'text'],
            [
                'home_stats',
                'home_stats',
                json_encode([
                    ['value' => 500, 'suffix' => '+', 'label' => 'Khách hàng tin dùng'],
                    ['value' => 120, 'suffix' => '+', 'label' => 'Sản phẩm nông sản'],
                    ['value' => 50, 'suffix' => '+', 'label' => 'Hộ nông dân liên kết'],
                    ['value' => 15, 'suffix' => ' năm', 'label' => 'Kinh nghiệm sản xuất'],
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'Các ô số liệu trang chủ',
                'repeater',
            ],
            ['product_commitments_title', 'product_detail', 'MIVI FOOD Cam kết', 'Tiêu đề', 'text'],
            [
                'product_commitments_items',
                'product_detail',
                "Chứng nhận VSATTP\n100% không phẩm màu\n100% không bảo quản\nNguồn gốc rõ ràng\nNông sản sạch từ vùng trồng\nCam kết chất lượng OCOP",
                'Danh sách cam kết (mỗi dòng là một mục; tùy ý thêm hoặc xóa dòng)',
                'textarea',
            ],
            ['about_page_hero_eyebrow', 'about_page', 'Về chúng tôi', 'Nhãn phía trên tiêu đề', 'text'],
            ['about_page_hero_title', 'about_page', 'Câu chuyện ' . $siteName, 'Tiêu đề đầu trang', 'text'],
            [
                'about_page_hero_image',
                'about_page',
                (string) (DB::table('settings')->where('key', 'about_main')->value('value') ?? ''),
                'Ảnh nền đầu trang',
                'image',
            ],
            ['about_page_mission_title', 'about_page', 'Sứ mệnh của chúng tôi', 'Tiêu đề phần sứ mệnh', 'text'],
            [
                'about_page_mission_description',
                'about_page',
                $siteName . " cam kết mang đến nông sản sạch, an toàn và đậm đà bản sắc Việt. Chúng tôi làm việc trực tiếp với nông dân và hợp tác xã, minh bạch hóa toàn bộ chuỗi cung ứng từ ruộng đến tay người tiêu dùng.\n\nMỗi sản phẩm đều được kiểm tra chất lượng, đóng gói cẩn thận và giao đến tay khách hàng với sự tận tâm cao nhất.",
                'Nội dung sứ mệnh (mỗi đoạn cách nhau bằng dòng trống)',
                'textarea',
            ],
            [
                'about_page_mission_image',
                'about_page',
                (string) (DB::table('settings')->where('key', 'about_small')->value('value') ?? ''),
                'Ảnh chính',
                'image',
            ],
            ['about_page_values_title', 'about_page', 'Giá trị cốt lõi', 'Tiêu đề phần giá trị cốt lõi', 'text'],
            [
                'about_page_core_values',
                'about_page',
                $this->aboutCoreValues(),
                'Giá trị cốt lõi',
                'repeater',
            ],
            ['npp_address', 'npp_page', '', 'Địa chỉ xưởng', 'textarea'],
            ['npp_phone', 'npp_page', '', 'Hotline Nhà phân phối', 'text'],
            ['npp_hero_label', 'npp_page', 'Nhà sản xuất trực tiếp', 'Nhãn Hero', 'text'],
            ['npp_hero_title', 'npp_page', 'Đồng hành cùng Nhà phân phối', 'Tiêu đề Hero', 'textarea'],
            ['npp_hero_description', 'npp_page', 'Kết nối trực tiếp với MIVI FOOD để tìm hiểu sản phẩm và cơ hội hợp tác.', 'Mô tả Hero', 'textarea'],
            [
                'npp_hero_images',
                'npp_page',
                json_encode([
                    ['caption' => '', 'image' => ''],
                    ['caption' => '', 'image' => ''],
                    ['caption' => '', 'image' => ''],
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'Ảnh xưởng trong Hero',
                'repeater',
            ],
            [
                'npp_stats',
                'npp_page',
                json_encode([
                    ['value' => '20+', 'label' => 'Tỉnh thành'],
                    ['value' => '', 'label' => 'Công suất'],
                    ['value' => '3', 'label' => 'Dây chuyền sản xuất'],
                    ['value' => 'OCOP 3 sao', 'label' => 'Chứng nhận OCOP'],
                    ['value' => 'ISO 22000', 'label' => 'Hệ thống quản lý an toàn thực phẩm'],
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'Số liệu Nhà phân phối',
                'repeater',
            ],
            ['npp_about_title', 'npp_page', 'Về xưởng MIVI FOOD', 'Tiêu đề Về xưởng', 'text'],
            ['npp_about_story', 'npp_page', '', 'Câu chuyện về xưởng (mỗi đoạn cách nhau một dòng trống)', 'textarea'],
            ['npp_trust_cards', 'npp_page', '[]', 'Lý do tin tưởng', 'repeater'],
            ['npp_process_title', 'npp_page', 'Quy trình sản xuất', 'Tiêu đề Quy trình', 'text'],
            ['npp_process_steps', 'npp_page', '[]', 'Các bước quy trình', 'repeater'],
            ['npp_products_title', 'npp_page', 'Danh mục sản phẩm', 'Tiêu đề Sản phẩm', 'text'],
            ['npp_certifications', 'npp_page', '[]', 'Chứng nhận', 'repeater'],
            ['npp_legal_company', 'npp_page', '', 'Tên pháp nhân', 'text'],
            ['npp_legal_tax_id', 'npp_page', '', 'Mã số thuế', 'text'],
            ['npp_legal_representative', 'npp_page', '', 'Người đại diện', 'text'],
            ['npp_legal_founded_year', 'npp_page', '', 'Năm thành lập', 'text'],
            ['npp_materials_title', 'npp_page', 'Vùng nguyên liệu', 'Tiêu đề Vùng nguyên liệu', 'text'],
            ['npp_materials', 'npp_page', '[]', 'Vùng nguyên liệu (ảnh và nội dung)', 'repeater'],
            ['npp_policy_title', 'npp_page', 'Chính sách hợp tác Nhà phân phối', 'Tiêu đề Chính sách NPP', 'text'],
            ['npp_policy_content', 'npp_page', '', 'Nội dung Chính sách NPP', 'textarea'],
            ['npp_policy_button', 'npp_page', 'Đặt lịch tư vấn', 'Nút Chính sách NPP', 'text'],
            ['npp_meta_description', 'npp_page', '', 'Meta mô tả trang Nhà phân phối', 'textarea'],
            ['npp_hero_primary_button', 'npp_page', 'Nhận catalogue & bảng giá', 'Nút chính Hero', 'text'],
            ['npp_hero_secondary_button', 'npp_page', 'Xem danh mục sản phẩm', 'Nút phụ Hero', 'text'],
            ['npp_hero_images_empty_message', 'npp_page', 'Ảnh xưởng sẽ hiển thị tại đây sau khi được tải lên.', 'Thông báo khi chưa có ảnh xưởng', 'textarea'],
            ['npp_hero_description_html', 'npp_page', '', 'Mô tả Hero (trình soạn thảo)', 'textarea'],
            ['npp_about_label', 'npp_page', 'Về xưởng', 'Nhãn phần Về xưởng', 'text'],
            ['npp_about_story_html', 'npp_page', '', 'Câu chuyện về xưởng (trình soạn thảo)', 'textarea'],
            ['npp_process_label', 'npp_page', 'Minh bạch trong sản xuất', 'Nhãn phần Quy trình', 'text'],
            ['npp_process_empty_message', 'npp_page', 'Thông tin các công đoạn sẽ được cập nhật.', 'Thông báo khi chưa có công đoạn', 'textarea'],
            ['npp_products_label', 'npp_page', 'Danh mục hợp tác', 'Nhãn phần Sản phẩm', 'text'],
            ['npp_products_empty_message', 'npp_page', 'Chưa có sản phẩm được bật hiển thị trong danh mục Nhà phân phối.', 'Thông báo khi chưa có sản phẩm', 'textarea'],
            ['npp_products_note', 'npp_page', 'Trang dành cho đối tác phân phối; không hiển thị giá bán lẻ hoặc chức năng mua hàng.', 'Ghi chú dưới danh mục sản phẩm', 'textarea'],
            ['npp_certifications_label', 'npp_page', 'Hồ sơ năng lực', 'Nhãn phần Chứng nhận', 'text'],
            ['npp_certifications_title', 'npp_page', 'Chứng nhận & pháp lý', 'Tiêu đề Chứng nhận & pháp lý', 'text'],
            ['npp_certifications_empty_message', 'npp_page', 'Thông tin chứng nhận sẽ được cập nhật.', 'Thông báo khi chưa có chứng nhận', 'textarea'],
            ['npp_legal_title', 'npp_page', 'Thông tin pháp nhân', 'Tiêu đề Thông tin pháp nhân', 'text'],
            ['npp_materials_label', 'npp_page', 'Nguồn gốc nguyên liệu', 'Nhãn phần Vùng nguyên liệu', 'text'],
            ['npp_materials_empty_message', 'npp_page', 'Thông tin vùng nguyên liệu sẽ được cập nhật.', 'Thông báo khi chưa có vùng nguyên liệu', 'textarea'],
            ['npp_registration_label', 'npp_page', 'Hợp tác cùng MIVI FOOD', 'Nhãn phần Đăng ký', 'text'],
            ['npp_registration_title', 'npp_page', 'Đăng ký Nhà phân phối', 'Tiêu đề Đăng ký', 'text'],
            ['npp_registration_description', 'npp_page', 'Để lại thông tin, đội ngũ MIVI FOOD sẽ liên hệ trao đổi về sản phẩm và nhu cầu hợp tác.', 'Mô tả phần Đăng ký', 'textarea'],
            ['npp_policy_content_html', 'npp_page', '', 'Nội dung Chính sách (trình soạn thảo)', 'textarea'],
            ['npp_meta_title', 'npp_page', '', 'Tiêu đề SEO trang Nhà phân phối', 'text'],
        ];

        DB::table('settings')->insertOrIgnore(array_map(
            static fn (array $setting): array => [
                'key' => $setting[0],
                'group' => $setting[1],
                'value' => $setting[2],
                'label' => $setting[3],
                'type' => $setting[4],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $settings,
        ));

        DB::table('settings')
            ->whereIn('key', ['about_main', 'about_small'])
            ->update(['group' => 'home_about']);

        $this->replacePlaceholder('home_about_description', $siteName);
        $this->replacePlaceholder('product_commitments_title', $siteName);

        DB::table('settings')->where('key', 'home_about_description')->update([
            'label' => 'Nội dung mô tả (mỗi đoạn cách nhau bằng dòng trống)',
        ]);
        DB::table('settings')->where('key', 'product_commitments_title')->update([
            'label' => 'Tiêu đề',
        ]);
        DB::table('settings')->where('key', 'about_page_mission_image')->update([
            'label' => 'Ảnh chính',
        ]);

        Cache::forget('store_settings');
    }

    public function down(): void
    {
        // Keep editable website content when rolling back.
    }

    private function aboutCoreValues(): string
    {
        $defaults = [
            ['title' => 'Chất lượng', 'description' => 'Kiểm soát nghiêm ngặt từ nguồn gốc đến thành phẩm', 'icon' => 'shield'],
            ['title' => 'Tận tâm', 'description' => 'Luôn lắng nghe và phục vụ khách hàng chu đáo', 'icon' => 'heart'],
            ['title' => 'Bền vững', 'description' => 'Hỗ trợ nông dân bản địa, bảo vệ môi trường', 'icon' => 'globe'],
        ];

        foreach ($defaults as $index => &$default) {
            $number = $index + 1;
            $default['title'] = (string) (
                DB::table('settings')->where('key', 'about_page_value_' . $number . '_title')->value('value')
                ?? $default['title']
            );
            $default['description'] = (string) (
                DB::table('settings')->where('key', 'about_page_value_' . $number . '_description')->value('value')
                ?? $default['description']
            );
        }
        unset($default);

        DB::table('settings')->whereIn('key', [
            'about_page_value_1_title',
            'about_page_value_1_description',
            'about_page_value_2_title',
            'about_page_value_2_description',
            'about_page_value_3_title',
            'about_page_value_3_description',
        ])->delete();

        return json_encode($defaults, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    private function replacePlaceholder(string $key, string $siteName): void
    {
        $setting = DB::table('settings')->where('key', $key)->first(['id', 'value']);
        if ($setting && strpos((string) $setting->value, '{name}') !== false) {
            DB::table('settings')
                ->where('id', $setting->id)
                ->update(['value' => str_replace('{name}', $siteName, (string) $setting->value)]);
        }
    }
};
