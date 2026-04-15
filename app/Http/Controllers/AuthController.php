<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Kreait\Firebase\Factory;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate request
        $request->validate([
            'email' => 'required|email|exists:admin,email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return response()->json([
                'success' => true,                 
                'message' => 'Welcome Admin!',
                'redirect_url' => route('admin.dashboard') 
            ]);
        } else {
            return response()->json([
                'success' => false,              
                'message' => 'Invalid email or password.'
            ], 401); 
        }
    }
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('auth.profile', compact('admin'));
    }
    public function profile_update(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:admin,email,' . $admin->id,
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        $admin->name = $request->name;
        $admin->email = $request->email;
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $image->getClientOriginalName());
            $folderPath = 'uploads/admin/';
            $image->move(public_path($folderPath), $filename);
            if ($admin->profile_image && file_exists(public_path($admin->profile_image))) {
                unlink(public_path($admin->profile_image));
            }
            $admin->image = $folderPath . $filename;
        }
        $admin->save();
        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!'
        ]);
    }
    public function changePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        // Check if current password matches
        if (!Hash::check($request->current_password, $admin->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Current password does not match.'
            ], 422);
        }

        // Update password
        $admin->password = Hash::make($request->new_password);
        $admin->save();

        return response()->json([
            'status' => true,
            'message' => 'Password changed successfully!'
        ]);
    }
    public function wallet_update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:accept,reject',
        ]);

        $user = User::findOrFail($request->id);
        if ($user->wallet_update_request != 0 || empty($user->wallet_update_amount)) {
            return redirect()->back()->with('error', 'No pending wallet update request for this user.');
        }
        try {
            if ($request->status === 'accept') {
                $user->wallet_balance += $user->wallet_update_amount;
                $user->wallet_update_request = 1; // accepted
                $user->save();

                return redirect()->back()->with('success', 'Wallet update accepted successfully.');
            }

            if ($request->status === 'reject') {
                $user->wallet_update_request = 2; // rejected
                $user->save();

                return redirect()->back()->with('success', 'Wallet update rejected successfully.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}