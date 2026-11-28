<?php

namespace Tests\Feature;

use App\Mail\NewNppRegistrationMail;
use App\Models\Category;
use App\Models\NppRegistration;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NppPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_npp_page_copy_outside_general_settings(): void
    {
        $admin = User::factory()->create([
            'type' => User::TYPE_ADMIN,
            'status' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertDontSee('Nhãn Hero');

        $this->get(route('admin.npp-page.edit'))
            ->assertOk()
            ->assertSee('Đầu trang')
        ->assertSee('Mô tả Hero')
        ->assertSee('Câu chuyện về xưởng');

        $repeaters = [
            'npp_hero_images' => [],
            'npp_stats' => [],
            'npp_trust_cards' => [],
            'npp_process_steps' => [],
            'npp_certifications' => [],
            'npp_materials' => [],
        ];

        $this->put(route('admin.npp-page.update'), [
            ...$repeaters,
            'npp_hero_title' => 'Tiêu đề do khách hàng viết',
            'npp_about_story_html' => '<p>Câu chuyện <strong>do khách hàng viết</strong>.</p>',
            'npp_meta_title' => 'SEO NPP tùy chỉnh',
        ])->assertRedirect()
            ->assertSessionHas('success');

        $this->get('/nha-phan-phoi')
            ->assertOk()
            ->assertSee('Tiêu đề do khách hàng viết')
            ->assertSee('<p>Câu chuyện <strong>do khách hàng viết</strong>.</p>', false);

        $this->assertDatabaseHas('settings', [
            'key' => 'npp_meta_title',
            'value' => 'SEO NPP tùy chỉnh',
        ]);
    }

    public function test_npp_page_shows_wholesale_product_details_without_retail_price(): void
    {
        $category = Category::query()->create([
            'name' => 'Nông sản',
            'slug' => 'nong-san',
        ]);
        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Sản phẩm dành cho NPP',
            'slug' => 'san-pham-danh-cho-npp',
            'price' => 123456,
            'packaging_spec' => 'Túi 100g',
            'carton_spec' => '20 hộp/thùng',
            'shelf_life' => '12 tháng',
            'is_active' => true,
            'is_npp_visible' => true,
        ]);
        $this->app->make(SettingService::class)->clearCache();

        $this->get('/nha-phan-phoi')
            ->assertOk()
            ->assertSee('Sản phẩm dành cho NPP')
            ->assertSee('Túi 100g')
            ->assertSee('20 hộp/thùng')
            ->assertSee('12 tháng')
            ->assertDontSee('123.456đ')
            ->assertSee('Nhận catalogue &amp; bảng giá', false)
            ->assertSee('Danh mục sản phẩm');
    }

    public function test_admin_can_hide_product_from_npp_catalog(): void
    {
        $admin = User::factory()->create([
            'type' => User::TYPE_ADMIN,
            'status' => 1,
        ]);
        $product = Product::query()->create([
            'name' => 'Sản phẩm ẩn với NPP',
            'slug' => 'san-pham-an-voi-npp',
            'price' => 25000,
            'image' => 'uploads/products/existing.jpg',
            'is_active' => true,
            'is_npp_visible' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('<input type="hidden" name="is_npp_visible" value="0">', false);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'price' => 25000,
                'existing_images' => ['uploads/products/existing.jpg'],
                'main_selector' => 'existing:uploads/products/existing.jpg',
                'is_npp_visible' => '0',
            ])
            ->assertRedirect(route('admin.products.show', $product));

        $this->assertFalse($product->refresh()->is_npp_visible);
        $this->get('/nha-phan-phoi')
            ->assertOk()
            ->assertDontSee('Sản phẩm ẩn với NPP');
    }

    public function test_footer_npp_cta_links_to_registration_form(): void
    {
        $this->get('/nha-phan-phoi')
            ->assertOk()
            ->assertSee('href="' . route('npp.index') . '#npp-registration"', false)
            ->assertDontSee('onsubmit="return false;"');
    }

    public function test_npp_registration_is_saved_separately_and_notifies_the_configured_email(): void
    {
        Mail::fake();
        Setting::query()->updateOrCreate(
            ['key' => 'email'],
            ['group' => 'contact', 'value' => 'npp@example.test', 'type' => 'text', 'label' => 'Email'],
        );
        $this->app->make(SettingService::class)->clearCache();

        $this->from('/nha-phan-phoi')
            ->post('/nha-phan-phoi', [
                'name' => 'Nguyễn An',
                'phone' => '0900000000',
                'company' => 'Cửa hàng An',
                'province' => 'Hưng Yên',
                'sales_channel' => 'Tạp hóa / bán sỉ',
                'need' => 'Làm NPP khu vực',
                'notes' => 'Vui lòng liên hệ.',
            ])
            ->assertRedirect(route('npp.index') . '#npp-registration')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('npp_registrations', [
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'province' => 'Hưng Yên',
            'need' => 'Làm NPP khu vực',
        ]);
        $this->assertDatabaseCount('contact_messages', 0);
        $this->assertSame(1, NppRegistration::query()->count());
        Mail::assertSent(NewNppRegistrationMail::class, fn (NewNppRegistrationMail $mail) => $mail->hasTo('npp@example.test'));
    }

    public function test_npp_form_rejects_provinces_outside_the_configured_34(): void
    {
        $this->from('/nha-phan-phoi')
            ->post('/nha-phan-phoi', [
                'name' => 'Nguyễn An',
                'phone' => '0900000000',
                'province' => 'Tỉnh không hợp lệ',
                'sales_channel' => 'Tạp hóa / bán sỉ',
                'need' => 'Làm NPP khu vực',
            ])
            ->assertSessionHasErrors('province');

        $this->assertDatabaseCount('npp_registrations', 0);
    }
}
