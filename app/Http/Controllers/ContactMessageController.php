<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewContactMessageAdmin;
use App\Mail\ContactMessageReceived;

class ContactMessageController extends Controller
{
    /**
     * عرض جميع الرسائل
     */
    public function index()
    {
        $messages = ContactMessage::latest()->get();
        return response()->json($messages);
    }

    /**
     * إنشاء رسالة جديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'nullable|string|max:20',
            'enquiry' => 'required|string',
        ]);

        $message = ContactMessage::create($request->all());

        // إرسال إيميل للمدير في الخلفية
        Mail::to('abdo.king22227@gmail.com')->queue(new NewContactMessageAdmin($message));

        // إرسال تأكيد للمستخدم في الخلفية
        Mail::to($message->email)->queue(new ContactMessageReceived($message));

        return response()->json([
            'message' => 'تم إرسال الرسالة بنجاح، وسيتم التواصل معك في أقرب وقت',
            'data' => $message
        ]);
    }

    /**
     * عرض رسالة واحدة
     */
    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);
        return response()->json($message);
    }

    /**
     * حذف رسالة
     */
    public function destroy($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return response()->json([
            'message' => 'تم حذف الرسالة بنجاح'
        ]);
    }
}
