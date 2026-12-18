<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use InvalidArgumentException;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    private const PORTAL_VIEWS = [
        'admin' => 'emails.admin-password-reset',
        'member' => 'emails.member-password-reset',
    ];

    public function __construct(
        public readonly string $portalType,
        public readonly string $portalName,
        public readonly string $accountName,
        public readonly string $loginIdentifier,
        public readonly string $newPassword,
        public readonly string $loginUrl,
        public readonly string $websiteUrl,
    ) {
        if (! array_key_exists($this->portalType, self::PORTAL_VIEWS)) {
            throw new InvalidArgumentException("Unsupported portal type [{$this->portalType}] for password reset mail.");
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->portalName} New Password - Anand Kashyap & Associates",
        );
    }

    public function content(): Content
    {
        return new Content(
            html: self::PORTAL_VIEWS[$this->portalType],
            text: 'emails.password-reset-text',
        );
    }
}
