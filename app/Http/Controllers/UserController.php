<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    // Register
    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|digits:10|unique:users,phone_number',
            'email' => 'required|email|unique:users,email|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'location' => 'required|string|max:255',
            'role' => 'required|string|in:admin',
            'password' => 'required|string|min:8|confirmed',
        ]);

        return $this->createUser($request, 'admin');
    }

    public function registerUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|digits:10|unique:users,phone_number',
            'email' => 'required|email|unique:users,email|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'location' => 'required|string|max:255',
            'role' => 'required|string|in:user,driver',
            'password' => 'required|string|min:8|confirmed',
        ]);

        return $this->createUser($request, $request->role);
    }

    private function createUser(Request $request, string $role)
    {
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('user_images')
            : 'images/defaults/default_user_img.jpg';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'location' => $request->location,
            'role' => $role,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
        ]);

        return response()->json(['message' => 'User registered successfully', 'user' => $user], 201);
    }


    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|string',
            'phone_number' => 'required|max:10|string',
            'password' => 'required|string|min:8|'
        ]);

        // Retrieve the user by email and phone number
        $user = User::where('email', $request->email)
            ->where('phone_number', $request->phone_number)
            ->first();

        // Check if email exists
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'Invalid email address'], 401);
        }

        // Check if phone number matches
        if ($user->phone_number !== $request->phone_number) {
            return response()->json(['message' => 'Invalid phone number'], 401);
        }

        // Check if password matches
        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid password'], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        $token = $user->createtoken('auth_token')->plainTextToken;

        return response()->json([
            'message:' => 'done successfully',
            'user:' => $user,
            'token:' => $token
        ], 201);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message:' => 'logout successful'], 200);
    }

    // Edit
    public function edit(UpdateUserRequest $request, User $user)
    {
        // Validate and filter data
        $data = array_filter($request->validated(), fn($value) => $value !== null && $value !== '');

        // Handle image upload
        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'image|mimes:jpg,png,jpeg|max:2048',
            ]);

            // Delete the old image if it's not the default
            if (!str_contains($user->image, 'default_user_image.jpg')) {
                Storage::delete($user->image);
            }

            // Store the new image
            $data['image'] = $request->file('image')->store('user_images', 'public');
        }

        // Handle wallet update
        if (isset($data['wallet'])) {
            $newWalletValue = $user->wallet + $data['wallet'];

            if ($newWalletValue > 100000) {
                return response()->json([
                    'message' => 'Wallet balance cannot exceed 100,000.',
                ], 400);
            }

            $data['wallet'] = $newWalletValue;
        }

        // Update user data
        $user->update($data);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user,
            'image_url' => asset('storage/' . $user->image),
        ], 200);
    }

    // Profile
    public function profile()
    {
        // Get the authenticated user
        $user = Auth::user();

        $user = $user->only(['name', 'phone_number', 'email', 'image', 'wallet', 'location']);

        return response()->json([
            'message' => 'User profile retrieved successfully',
            'user' => $user,
        ], 200);
    }
}
