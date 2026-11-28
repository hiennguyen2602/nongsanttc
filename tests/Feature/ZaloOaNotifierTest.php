<?php

namespace Tests\Feature;

use App\Models\NppRegistration;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\ZaloOaNotifier;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ZaloOaNotifierTest extends TestCase
{
    public function test_new_order_is_sent_to_the_configured_zalo_oa_recipient(): void
    {
        $this->configureZalo();
        Http::fake([
            'https://openapi.zalo.me/v3.0/oa/message/cs' => Http::response(['error' => 0], 200),
        ]);

        $order = new Order([
            'order_code' => 'NS12345678',
            'customer_name' => 'Nguyễn An',
            'customer_phone' => '0900000000',
            'total' => 125000,
        ]);
        $order->id = 12;
        $order->setRelation('items', collect([
            new OrderItem([
                'product_name' => 'Cơm cháy',
                'variant_label' => 'Hộp 100g',
                'quantity' => 2,
            ]),
        ]));

        app(ZaloOaNotifier::class)->sendNewOrder($order);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://openapi.zalo.me/v3.0/oa/message/cs'
            && $request->hasHeader('access_token', 'test-oa-token')
            && $request['recipient']['user_id'] === 'test-recipient'
            && str_contains($request['message']['text'], 'Mã đơn: NS12345678')
            && str_contains($request['message']['text'], 'Cơm cháy (Hộp 100g) x2')
        );
    }

    public function test_new_npp_registration_is_sent_to_zalo(): void
    {
        $this->configureZalo();
        Http::fake([
            'https://openapi.zalo.me/v3.0/oa/message/cs' => Http::response(['error' => 0], 200),
        ]);

        $registration = new NppRegistration([
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'company' => 'Cửa hàng An',
            'province' => 'Hưng Yên',
            'sales_channel' => 'Tạp hóa / bán sỉ',
            'need' => 'Làm NPP khu vực',
        ]);
        $registration->id = 34;

        app(ZaloOaNotifier::class)->sendNewNppRegistration($registration);

        Http::assertSent(fn (Request $request): bool => $request['recipient']['user_id'] === 'test-recipient'
            && str_contains($request['message']['text'], 'ĐĂNG KÝ NHÀ PHÂN PHỐI MỚI')
            && str_contains($request['message']['text'], 'Nguyễn An')
            && str_contains($request['message']['text'], '0900000000')
        );
    }

    public function test_zalo_notifications_are_skipped_when_credentials_are_missing(): void
    {
        Config::set('services.zalo.oa_access_token', null);
        Config::set('services.zalo.recipient_user_id', null);
        Http::fake();

        $registration = new NppRegistration([
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'province' => 'Hưng Yên',
            'sales_channel' => 'Tạp hóa / bán sỉ',
            'need' => 'Làm NPP khu vực',
        ]);
        $registration->id = 34;

        app(ZaloOaNotifier::class)->sendNewNppRegistration($registration);

        Http::assertNothingSent();
    }

    private function configureZalo(): void
    {
        Config::set('services.zalo.oa_access_token', 'test-oa-token');
        Config::set('services.zalo.recipient_user_id', 'test-recipient');
    }
}
