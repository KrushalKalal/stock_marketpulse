<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function user_list()
    {
        $users = User::all();
        return view('users.list', compact('users'));
    }
    public function users_status_update(Request $request)
    {
        $user = User::find($request->id);
        if ($user) {
            $user->status = $request->status;
            $user->save();
            return response()->json(['message' => 'Status updated successfully.']);
        }
        return response()->json(['message' => 'User not found.'], 404);
    }
}