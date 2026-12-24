<?php

namespace App\Mail;

use App\Models\Renewal;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class RenewalNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public readonly string $contactName, public readonly Renewal $renewal, public readonly Collection $bankAccounts)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $this->renewal->loadMissing(['hostingAccounts.mainDomain', 'domains']);

        $services = $this->renewal->hostingAccounts
            ->map(fn ($hostingAccount) => $hostingAccount->mainDomain?->name)
            ->toBase()
            ->merge($this->renewal->domains->pluck('name'))
            ->filter()
            ->unique()
            ->values();

        $subject = 'Aviso de renovación de servicios';

        if ($services->isNotEmpty()) {
            $subject .= ' - '.$services->implode(', ');
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.renewal.notification',
            //			with: ['contactName' => $this->contactName, 'renewal' => $this->renewal, 'bankAccounts' => $this->bankAccounts],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
