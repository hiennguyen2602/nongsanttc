<?php

namespace App\Mail;

use App\Models\NppRegistration;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewNppRegistrationMail extends Mailable
{
    public function __construct(public NppRegistration $registration) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Đăng ký Nhà phân phối mới - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.npp-registration.new',
            with: [
                'registrationUrl' => route('admin.npp-registrations.show', $this->registration, absolute: true),
            ],
        );
    }
}
