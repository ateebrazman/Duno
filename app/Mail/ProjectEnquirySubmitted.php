<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectEnquirySubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $brand = (string) config('duno.name', 'Duno');
        $company = $this->enquiry->company ? " ({$this->enquiry->company})" : '';

        return new Envelope(
            replyTo: [$this->enquiry->email],
            subject: "[{$brand}] New project enquiry from {$this->enquiry->name}{$company}",
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.enquiry-submitted',
        );
    }
}
