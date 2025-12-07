<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    /**
     * عرض بيانات من نحن
     */
    public function index()
    {
        $about = AboutUs::first();
        return response()->json($about);
    }

    /**
     * إنشاء أو تحديث السجل (صفحة واحدة فقط)
     */
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // السجل الوحيد
        $about = AboutUs::first() ?? new AboutUs();

        $about->title = $request->input('title');
        $about->content = $request->input('content');

        // رفع الصورة
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('about', 'public');
            $about->image = url('public/storage/' . $path);
        }

        $about->save();

        return response()->json([
            'message' => 'تم حفظ البيانات بنجاح',
            'data' => $about
        ]);
    }

    /**
     * حذف السجل عند الحاجة
     */
    public function destroy()
    {
        $about = AboutUs::first();

        if (!$about) {
            return response()->json(['message' => 'لا يوجد بيانات لحذفها'], 404);
        }

        $about->delete();

        return response()->json(['message' => 'تم حذف البيانات بنجاح']);
    }
}
