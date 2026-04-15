<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function post_list()
    {
        $posts = Post::with(['user', 'likes', 'comments.user'])->latest()->get();
        return response()->json([
            'status' => true,
            'message' => 'posts',
            'data' => $posts,
        ]);
    }
    public function create_post(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'caption' => 'nullable|string|max:500',
            'media' => 'required|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $file = $request->file('media');
        $ext = $file->getClientOriginalExtension();
        $type = in_array($ext, ['mp4', 'mov', 'avi']) ? 'video' : 'image';

        $filename = time() . '_' . uniqid() . '.' . $ext;
        $dest = public_path('uploads/posts');
        if (!file_exists($dest)) mkdir($dest, 0777, true);
        $file->move($dest, $filename);
       
        $user = Auth::user();
        $post = Post::create([
            'user_id' => $user->id,
            'caption' => $request->caption,
            'media_path' => 'uploads/posts/' . $filename,
            'media_type' => $type,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Post created successfully',
            'data' => $post,
        ]);
    }
    public function destroy_post($id)
    {
        $post = Post::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$post) {
            return response()->json(['status' => false, 'message' => 'Post not found or unauthorized'], 404);
        }

        if (file_exists(public_path($post->media_path))) {
            unlink(public_path($post->media_path));
        }

        $post->delete();
        return response()->json(['status' => true, 'message' => 'Post deleted']);
    }
    public function feed()
    {
        $user = Auth::user();
        $followingIds = $user->following()->pluck('following_id')->toArray();
        $followingPosts = Post::with(['user', 'likes', 'comments.user'])
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->get();

        $otherPosts = Post::with(['user', 'likes', 'comments.user'])
            ->whereNotIn('user_id', $followingIds)
            ->inRandomOrder()
            ->get();

        $allPosts = $followingPosts->concat($otherPosts);

        return response()->json([
            'status' => true,
            'message' => 'Feed retrieved successfully',
            'data' => $allPosts,
        ]);
    }
}
