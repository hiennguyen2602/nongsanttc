<?php

namespace Tests\Feature;

use App\Models\Policy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_policy_page_is_rendered_and_listed_in_the_footer(): void
    {
        Policy::query()->create([
            'title' => 'Chính sách giao hàng',
            'slug' => 'chinh-sach-giao-hang',
            'content' => '<p>Thông tin giao hàng.</p>',
        ]);

        $this->get('/chinh-sach/chinh-sach-giao-hang')
            ->assertOk()
            ->assertSee('Chính sách giao hàng')
            ->assertSee('<p>Thông tin giao hàng.</p>', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Chính sách giao hàng')
            ->assertSee('/chinh-sach/chinh-sach-giao-hang')
            ->assertDontSee('Chính sách bảo mật');
    }
}
