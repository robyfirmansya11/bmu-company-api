<?php

namespace App\Mail;

use App\Models\ContactUs;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ContactUsMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactUs $contact
    ) {}

    public function build()
    {
        return $this
            ->subject('Contact Us - ' . ($this->contact->subject ?? 'No Subject'))
            ->view('emails.contact-us');
    }
}
