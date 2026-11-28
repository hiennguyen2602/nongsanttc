<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeStatsSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_a_customer_defined_number_of_statistics(): void
    {
        Setting::query()->where('key', 'home_stats')->update([
            'value' => json_encode([
                ['value' => 12, 'suffix' => '+', 'label' => 'Stat one'],
                ['value' => 34, 'suffix' => ' ha', 'label' => 'Stat two'],
                ['value' => 56, 'suffix' => '%', 'label' => 'Stat three'],
                ['value' => 78, 'suffix' => '', 'label' => 'Stat four'],
                ['value' => 90, 'suffix' => ' năm', 'label' => 'Stat five'],
            ]),
        ]);
        $this->app->make(SettingService::class)->clearCache();

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Stat one')
            ->assertSee('Stat five')
            ->assertSee('data-stat-suffix=" ha"', false)
            ->assertSee('style="--home-stats-mobile-columns: 2; --home-stats-desktop-columns: 4;"', false);

        $this->assertSame(5, substr_count($response->getContent(), 'class="home-stats-item'));
    }
}
