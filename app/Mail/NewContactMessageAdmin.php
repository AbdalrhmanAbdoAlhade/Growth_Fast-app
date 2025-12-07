<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // ✅
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewContactMessageAdmin extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $messageData;

    public function __construct(ContactMessage $message)
    {
        $this->messageData = $message;
    }

    public function build()
    {
        return $this->subject('رسالة جديدة من نموذج التواصل')
            ->view('emails.new_contact_admin')
            ->with(['messageData' => $this->messageData]);
    }
}
