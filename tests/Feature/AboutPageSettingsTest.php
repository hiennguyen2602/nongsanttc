<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_uses_its_own_images_and_editable_copy(): void
    {
        Setting::query()->updateOrCreate(
            ['key' => 'about_main'],
            ['group' => 'home_about', 'value' => 'uploads/home-hero.jpg', 'type' => 'image', 'label' => 'Home hero'],
        );
        Setting::query()->updateOrCreate(
            ['key' => 'about_small'],
            ['group' => 'home_about', 'value' => 'uploads/home-mission.jpg', 'type' => 'image', 'label' => 'Home mission'],
        );

        Setting::query()->where('key', 'about_page_hero_image')->update(['value' => 'uploads/page-hero.jpg']);
        Setting::query()->where('key', 'about_page_mission_image')->update(['value' => 'uploads/page-mission.jpg']);
        Setting::query()->where('key', 'about_page_hero_title')->update(['value' => 'A customer-written story']);
        Setting::query()->where('key', 'about_page_mission_title')->update(['value' => 'Our custom mission']);
        Setting::query()->where('key', 'about_page_mission_description')->update([
            'value' => "First customer paragraph.\n\nSecond customer paragraph.",
        ]);
        Setting::query()->where('key', 'about_page_values_title')->update(['value' => 'Our values']);
        Setting::query()->where('key', 'about_page_core_values')->update([
            'value' => json_encode([
                ['title' => 'Care', 'description' => 'Care description', 'icon' => 'shield'],
                ['title' => 'Trust', 'description' => 'Trust description', 'icon' => 'heart'],
                ['title' => 'Sustainability', 'description' => 'Sustainable description', 'icon' => 'globe'],
                ['title' => 'Customer added value', 'description' => 'Additional description', 'icon' => 'leaf'],
            ], JSON_THROW_ON_ERROR),
        ]);

        $this->app->make(SettingService::class)->clearCache();

        $response = $this->get('/ve-chung-toi')
            ->assertOk()
            ->assertSee('A customer-written story')
            ->assertSee('Our custom mission')
            ->assertSee('First customer paragraph.')
            ->assertSee('Second customer paragraph.')
            ->assertSee('Our values')
            ->assertSee('Care')
            ->assertSee('Trust')
            ->assertSee('Sustainability')
            ->assertSee('Customer added value')
            ->assertSee('M20.5 3.5C10 3.5 4 7 4 13c0 3 2 5 5 5 6 0 9.5-6 11.5-14.5Z', false)
            ->assertSee('grid grid-cols-1 gap-8 md:grid-cols-3')
            ->assertSee('uploads/page-hero.jpg')
            ->assertSee('uploads/page-mission.jpg')
            ->assertDontSee('uploads/home-hero.jpg')
            ->assertDontSee('uploads/home-mission.jpg');

        $this->assertSame(
            4,
            substr_count($response->getContent(), 'class="rounded-xl bg-white p-6 shadow-sm"'),
        );
    }
}
