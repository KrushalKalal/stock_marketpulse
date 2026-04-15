<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function followOrUnfollow($followingId)
    {
        $userId = Auth::id();

        if ($userId == $followingId) {
            return response()->json([
                'status' => false,
                'message' => 'You cannot follow yourself'
            ], 400);
        }

        $follow = Follow::where('follower_id', $userId)
            ->where('following_id', $followingId)
            ->first();

        if ($follow) {
            $follow->delete();
            $message = 'Unfollowed successfully';
        } else {
            Follow::create([
                'follower_id' => $userId,
                'following_id' => $followingId,
            ]);
            $message = 'Followed successfully';
        }

        return response()->json([
            'status' => true,
            'message' => $message,
        ]);
    }

    public function followersList()
    {
        $userId = Auth::id();

        $followers = Follow::with('follower')
            ->where('following_id', $userId)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->follower->id,
                    'name' => $item->follower->name,
                    'user_name' => $item->follower->user_name ?? null,
                    'profile_image' => $item->follower->profile_image ?? null,
                ];
            });

        return response()->json([
            'status' => true,
            'followers_count' => $followers->count(),
            'data' => $followers,
        ]);
    }

    public function followingList()
    {
        $userId = Auth::id();

        $following = Follow::with('following')
            ->where('follower_id', $userId)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->following->id,
                    'name' => $item->following->name,
                    'user_name' => $item->following->user_name ?? null,
                    'profile_image' => $item->following->profile_image ?? null,
                ];
            });

        return response()->json([
            'status' => true,
            'following_count' => $following->count(),
            'data' => $following,
        ]);
    }
}
