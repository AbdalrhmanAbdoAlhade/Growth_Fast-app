<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    /**
     * عرض الإعدادات
     */
    public function index()
    {
        $settings = AppSetting::first();
        return response()->json($settings);
    }

    /**
     * إنشاء أو تحديث الإعدادات
     */
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_description' => 'nullable|string',
            'platform_name' => 'required|string',
            'platform_link' => 'required|string',
            'contact_phone' => 'required|string',
            'contact_email' => 'required|email',
            'contact_address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // يوجد سجل واحد فقط
        $settings = AppSetting::first() ?? new AppSetting();

        $settings->app_name = $request->app_name;
        $settings->app_description = $request->app_description;
        $settings->platform_name = $request->platform_name;
        $settings->platform_link = $request->platform_link;
        $settings->contact_phone = $request->contact_phone;
        $settings->contact_email = $request->contact_email;
        $settings->contact_address = $request->contact_address;
        $settings->latitude = $request->latitude;
        $settings->longitude = $request->longitude;

        if ($request->hasFile('app_logo')) {
            $path = $request->file('app_logo')->store('settings', 'public');
            $settings->app_logo = url('public/storage/' . $path);
        }

        $settings->save();

        return response()->json([
            'message' => 'تم حفظ الإعدادات بنجاح',
            'data' => $settings
        ]);
    }

    /**
     * حذف الإعدادات
     */
    public function destroy()
    {
        $settings = AppSetting::first();

        if (!$settings) {
            return response()->json(['message' => 'لا توجد إعدادات لحذفها'], 404);
        }

        $settings->delete();

        return response()->json(['message' => 'تم حذف الإعدادات']);
    }
}
