<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ContactMessageReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $messageData;

    public function __construct(ContactMessage $message)
    {
        $this->messageData = $message;
    }

    public function build()
    {
        return $this->subject('تم استلام رسالتك')
            ->view('emails.contact_received')
            ->with(['messageData' => $this->messageData]);
    }
}
