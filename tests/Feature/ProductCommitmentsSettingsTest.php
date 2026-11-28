<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCommitmentsSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_detail_uses_the_configured_title_and_variable_commitment_list(): void
    {
        Product::query()->create([
            'name' => 'Test product',
            'slug' => 'test-product',
            'is_active' => true,
        ]);
        Setting::query()->where('key', 'product_commitments_title')->update(['value' => '{name} Custom commitments']);
        Setting::query()->where('key', 'product_commitments_items')->update([
            'value' => "First commitment\nSecond commitment\nThird commitment\nFourth commitment\nFifth commitment\nSixth commitment\nSeventh commitment",
        ]);
        $this->app->make(SettingService::class)->clearCache();

        $response = $this->get('/san-pham/test-product');

        $response->assertOk()
            ->assertSee('{name} Custom commitments')
            ->assertDontSee('MIVI FOOD Custom commitments')
            ->assertSee('First commitment')
            ->assertSee('Seventh commitment');

        $this->assertSame(
            7,
            substr_count($response->getContent(), 'class="flex items-start gap-3 text-sm text-slate-700"'),
        );
    }
}
