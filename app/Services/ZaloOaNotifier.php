<?php

namespace App\Services;

use App\Models\NppRegistration;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ZaloOaNotifier
{
    public function sendNewOrder(Order $order): void
    {
        $items = $order->items
            ->take(10)
            ->map(static function ($item): string {
                $variant = filled($item->variant_label) ? " ({$item->variant_label})" : '';

                return "- {$item->product_name}{$variant} x{$item->quantity}";
            })
            ->implode("\n");

        if ($order->items->count() > 10) {
            $items .= "\n- Và ".($order->items->count() - 10).' sản phẩm khác';
        }

        $message = implode("\n", array_filter([
            'ĐƠN HÀNG MỚI',
            'Mã đơn: '.$order->order_code,
            'Khách hàng: '.$order->customer_name,
            'Điện thoại: '.$order->customer_phone,
            'Tổng tiền: '.$order->formattedTotal(),
            $items,
            'Quản lý đơn hàng: '.route('admin.orders.show', $order, absolute: true),
        ], static fn (?string $line): bool => filled($line)));

        $this->sendText($message, 'new_order', $order->id);
    }

    public function sendNewNppRegistration(NppRegistration $registration): void
    {
        $message = implode("\n", array_filter([
            'ĐĂNG KÝ NHÀ PHÂN PHỐI MỚI',
            'Họ tên: '.$registration->name,
            'Điện thoại: '.$registration->phone,
            filled($registration->company) ? 'Đơn vị: '.$registration->company : null,
            'Khu vực: '.$registration->province,
            'Kênh bán: '.$registration->sales_channel,
            'Nhu cầu: '.$registration->need,
            filled($registration->notes) ? 'Ghi chú: '.Str::limit($registration->notes, 300) : null,
            'Quản lý đăng ký: '.route('admin.npp-registrations.show', $registration, absolute: true),
        ], static fn (?string $line): bool => filled($line)));

        $this->sendText($message, 'new_npp_registration', $registration->id);
    }

    private function sendText(string $message, string $event, int|string $recordId): void
    {
        $accessToken = config('services.zalo.oa_access_token');
        $recipientUserId = config('services.zalo.recipient_user_id');

        if (! filled($accessToken) || ! filled($recipientUserId)) {
            Log::notice('Zalo OA notification skipped because its credentials or recipient are not configured.', [
                'event' => $event,
                'record_id' => $recordId,
            ]);

            return;
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['access_token' => $accessToken])
                ->timeout(5)
                ->post(config('services.zalo.message_url'), [
                    'recipient' => ['user_id' => $recipientUserId],
                    'message' => ['text' => Str::limit($message, 1800, '...')],
                ]);
        } catch (ConnectionException $exception) {
            Log::error('Failed to connect to Zalo OA while sending a notification.', [
                'event' => $event,
                'record_id' => $recordId,
                'error' => $exception->getMessage(),
            ]);

            return;
        }

        if (! $response->successful() || (int) $response->json('error', -1) !== 0) {
            Log::error('Zalo OA rejected a notification.', [
                'event' => $event,
                'record_id' => $recordId,
                'http_status' => $response->status(),
                'api_error' => $response->json('error'),
                'api_message' => $response->json('message'),
            ]);
        }
    }
}
