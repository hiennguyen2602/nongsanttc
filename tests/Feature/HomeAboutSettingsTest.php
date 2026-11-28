<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeAboutSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_editable_about_copy_and_a_variable_number_of_commitments(): void
    {
        Setting::query()->where('key', 'home_about_eyebrow')->update(['value' => 'Custom eyebrow']);
        Setting::query()->where('key', 'home_about_kicker')->update(['value' => 'Custom kicker']);
        Setting::query()->where('key', 'home_about_title')->update(['value' => 'Custom title']);
        Setting::query()->where('key', 'home_about_description')->update([
            'value' => "{name} entered by customer.\n\nSecond custom paragraph.",
        ]);
        Setting::query()->where('key', 'home_about_commitments')->update([
            'value' => "First promise\nSecond promise\nThird promise\nFourth promise",
        ]);
        Setting::query()->where('key', 'home_about_badge_value')->update(['value' => '42%']);
        Setting::query()->where('key', 'home_about_badge_label')->update(['value' => 'Custom badge']);
        Setting::query()->where('key', 'home_about_button_text')->update(['value' => 'Custom button']);

        $this->app->make(SettingService::class)->clearCache();

        $this->get('/')
            ->assertOk()
            ->assertSee('Custom eyebrow')
            ->assertSee('Custom kicker')
            ->assertSee('Custom title')
            ->assertSee('{name} entered by customer.')
            ->assertDontSee('MIVI FOOD entered by customer.')
            ->assertSee('Second custom paragraph.')
            ->assertSee('First promise')
            ->assertSee('Fourth promise')
            ->assertSee('42%')
            ->assertSee('Custom badge')
            ->assertSee('Custom button');
    }

    public function test_homepage_escapes_admin_entered_about_text(): void
    {
        Setting::query()->where('key', 'home_about_title')->update(['value' => '<script>alert(1)</script>']);
        $this->app->make(SettingService::class)->clearCache();

        $this->get('/')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
