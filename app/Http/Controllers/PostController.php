<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * عرض جميع المقالات
     */
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return response()->json($posts);
    }

    /**
     * إنشاء مقالة جديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $post = new Post();
        $post->title = $request->title;
        $post->content = $request->input('content');
        $post->user_id = auth()->id();
        $post->slug = Str::slug($request->title) . '-' . uniqid();

        // رفع الصورة
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $post->image = url('public/storage/' . $path);
        }

        $post->save();

        return response()->json([
            'message' => 'تم إنشاء المقال بنجاح',
            'data' => $post
        ]);
    }

    /**
     * عرض مقالة واحدة
     */
    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return response()->json($post);
    }

    /**
     * تحديث مقالة
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $post->title = $request->title ?? $post->title;
        $post->content = $request->input('content') ?? $post->content;

        // تحديث الصورة
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $post->image = url('public/storage/' . $path);
        }

        $post->save();

        return response()->json([
            'message' => 'تم تحديث المقال بنجاح',
            'data' => $post
        ]);
    }

    /**
     * حذف مقالة
     */
    public function destroy($id)
    {
        Post::findOrFail($id)->delete();

        return response()->json([
            'message' => 'تم حذف المقال بنجاح',
        ]);
    }

    /**
     * نشر أو إلغاء نشر مقالة
     */
    public function togglePublish($id)
    {
        $post = Post::findOrFail($id);
        $post->is_published = !$post->is_published;
        $post->save();

        return response()->json([
            'message' => $post->is_published ? 'تم نشر المقال' : 'تم إلغاء النشر',
            'data' => $post
        ]);
    }
}
