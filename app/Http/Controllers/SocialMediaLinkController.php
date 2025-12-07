<?php

namespace App\Http\Controllers;

use App\Models\SocialMediaLink;
use Illuminate\Http\Request;

class SocialMediaLinkController extends Controller
{
    /**
     * عرض جميع الروابط
     */
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => SocialMediaLink::latest()->get()
        ]);
    }

    /**
     * إنشاء رابط جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'platform_name' => 'required|string',
            'icon_class' => 'nullable|string',
            'link' => 'required|url'
        ]);

        $link = SocialMediaLink::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'تم إنشاء الرابط بنجاح',
            'data' => $link
        ]);
    }

    /**
     * عرض رابط واحد
     */
    public function show($id)
    {
        $link = SocialMediaLink::find($id);

        if (!$link) {
            return response()->json([
                'status' => false,
                'message' => 'الرابط غير موجود'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $link
        ]);
    }

    /**
     * تحديث رابط
     */
    public function update(Request $request, $id)
    {
        $link = SocialMediaLink::find($id);

        if (!$link) {
            return response()->json([
                'status' => false,
                'message' => 'الرابط غير موجود'
            ], 404);
        }

        $request->validate([
            'platform_name' => 'sometimes|string',
            'icon_class' => 'nullable|string',
            'link' => 'sometimes|url'
        ]);

        $link->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث الرابط بنجاح',
            'data' => $link
        ]);
    }

    /**
     * حذف رابط
     */
    public function destroy($id)
    {
        $link = SocialMediaLink::find($id);

        if (!$link) {
            return response()->json([
                'status' => false,
                'message' => 'الرابط غير موجود'
            ], 404);
        }

        $link->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم حذف الرابط بنجاح'
        ]);
    }
}
