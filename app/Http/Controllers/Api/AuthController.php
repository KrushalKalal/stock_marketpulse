<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|digits_between:10,15',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('phone', $request->phone)->first();
        if ($user) {
            if ($user->status == 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Your account is deactivated by admin'
                ], 403);
            }
            $otp = mt_rand(100000, 999999);
            $user->update([
                'phone_otp' => $otp,
                'phone_otp_status' => 0,
            ]);
            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully',
                'data' => [
                    'phone' => $user->phone,
                    'phone_otp' => $otp
                ],
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Phone number not found',
                'data' => [
                    'phone' => $request->phone,
                ]
            ], 404);
        }
    }
    
    public function register(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|digits_between:10,15|unique:users,phone',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'status' => 1,
            'wallet_balance' => 1000000.00,
        ]);

        // Optional: generate 6-digit OTP
        $otp = random_int(100000, 999999);
        $user->update([
            'phone_otp' => $otp,
            'phone_otp_status' => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User registered successfully. OTP sent for phone verification.',
            'data' => [
                'user' => $user,
                'phone_otp' => $otp
            ]
        ], 201);
    }
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|digits_between:10,15',
            'phone_otp' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Phone number not found'
            ], 404);
        }
        if ($user->status == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Your account is deactivated by admin'
            ], 403);
        }
        if ($user->phone_otp != $request->phone_otp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP'
            ], 401);
        }
        $user->update([
            'phone_otp_status' => 1,
            'phone_otp' => null,
        ]);

        $token = $user->createToken("API TOKEN")->plainTextToken;
        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 200);
    }
    public function wallet_update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $user = User::findOrFail($request->user_id);

        $user->wallet_update_request = 0; 
        $user->wallet_update_amount = $request->amount;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Wallet update request submitted successfully.',
            'wallet_update_request' => $user->wallet_update_request,
            'wallet_update_amount' => $user->wallet_update_amount
        ],200);
    }
    public function all_users()
    {
        $users = User::all();
        return response()->json([
            'status' => 'success',
            'message' => 'All users retrieved successfully.',
            'data' => $users
        ], 200);
    }
    public function profile_update(Request $request)
    {
        $user = Auth::user();

        // ✅ Validate inputs
        $validator = Validator::make($request->all(), [
            'name'          => 'nullable|string|max:255',
            'user_name'     => 'nullable|string|max:255|unique:users,user_name,' . $user->id,
            'email'         => 'nullable|email|unique:users,email,' . $user->id,
            'phone'         => 'nullable|string|unique:users,phone,' . $user->id,
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // ✅ Handle profile image upload (public/profile_images)
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                unlink(public_path($user->profile_image));
            }

            $image = $request->file('profile_image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destination = public_path('profile_images');

            // Create folder if not exists
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // Move uploaded file to /public/profile_images
            $image->move($destination, $filename);

            // Save relative path in DB
            $user->profile_image = 'profile_images/' . $filename;
        }

        // ✅ Update user data
        $user->fill($request->only(['name', 'user_name', 'email', 'phone', 'address', 'city']));
        $user->save();

        // ✅ Clean response with full image URL
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'user_name' => $user->user_name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'city' => $user->city,
            'profile_image' => $user->profile_image
                ? asset($user->profile_image)
                : null,
        ];

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'data' => $data,
        ]);
    }
    public function profile()
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not authenticated',
            ], 401);
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Profile retrieved successfully',
            'data' => $user,
        ]);
    }
}