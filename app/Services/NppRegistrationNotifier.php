<?php

namespace App\Services;

use App\Mail\NewNppRegistrationMail;
use App\Models\NppRegistration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class NppRegistrationNotifier
{
    public function __construct(private ZaloOaNotifier $zalo) {}

    public function notify(NppRegistration $registration): void
    {
        $this->sendEmail($registration);
        $this->zalo->sendNewNppRegistration($registration);
    }

    public function sendEmail(NppRegistration $registration): void
    {
        $recipient = store_setting('email');

        if (! filled($recipient)) {
            Log::warning('NPP registration email notification skipped because no recipient email is configured.', [
                'registration_id' => $registration->id,
            ]);

            return;
        }

        try {
            Mail::to($recipient)->send(new NewNppRegistrationMail($registration));
        } catch (TransportExceptionInterface|InvalidArgumentException $exception) {
            Log::error('Failed to send NPP registration email notification.', [
                'registration_id' => $registration->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
