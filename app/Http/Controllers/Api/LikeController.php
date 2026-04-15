<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function likeOrUnlike($postId)
    {
        $user = Auth::user();

        // ✅ Check auth
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        // ✅ Ensure post exists
        $post = Post::find($postId);
        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // ✅ Like/Unlike logic
        $like = Like::where('user_id', $user->id)->where('post_id', $postId)->first();

        if ($like) {
            $like->delete();
            $message = 'Post unliked';
        } else {
            Like::create([
                'user_id' => $user->id,
                'post_id' => $postId,
            ]);
            $message = 'Post liked';
        }

        // ✅ Return total likes for that post
        $likeCount = Like::where('post_id', $postId)->count();

        return response()->json([
            'status' => true,
            'message' => $message,
            'like_count' => $likeCount,
        ]);
    }
}
