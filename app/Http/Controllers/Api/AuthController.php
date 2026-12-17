<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Authenticate a user and return their data.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 401);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $deviceToken = Str::random(64);
        $user->update(['active_session_token' => $deviceToken]);
        $request->session()->put('device_token', $deviceToken);

        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        if ($user->isTenant() && $user->tenant) {
            $data['tenant'] = $user->tenant->load('room');
        }

        return response()->json($data)->header('X-CSRF-TOKEN', csrf_token());
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): JsonResponse
    {
        if ($user = $request->user()) {
            $user->update(['active_session_token' => null]);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Berhasil keluar.'])->header('X-CSRF-TOKEN', csrf_token());
    }

    /**
     * Return the currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        if ($user->isTenant() && $user->tenant) {
            $data['tenant'] = $user->tenant->load('room');
        }

        return response()->json($data);
    }

    /**
     * Update the authenticated user's profile and credentials.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (! empty($validated['password'])) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                return response()->json(['message' => 'Kata sandi saat ini tidak sesuai.'], 422);
            }
            $user->password = $validated['password'];
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        if ($user->isTenant() && $user->tenant) {
            $user->tenant->update(['name' => $validated['name']]);
        }

        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        if ($user->isTenant() && $user->tenant) {
            $data['tenant'] = $user->tenant->fresh()->load('room');
        }

        return response()->json($data);
    }

    /**
     * Update the authenticated tenant's login email.
     */
    public function updateEmail(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Kata sandi saat ini salah.'], 422);
        }

        if ($validated['email'] === $user->email) {
            return response()->json([
                'message' => 'Email sama dengan email saat ini.',
                'email' => $user->email,
            ]);
        }

        $user->update(['email' => $validated['email']]);

        return response()->json([
            'message' => 'Email login berhasil diperbarui.',
            'email' => $user->email,
        ]);
    }

    /**
     * Update the authenticated tenant's password.
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Kata sandi saat ini salah.'], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        try {
            Auth::logoutOtherDevices($validated['password']);
        } catch (\Throwable) {
            // Fallback when session driver (e.g. cookie) does not support server-side invalidation.
        }

        $request->session()->regenerate();

        return response()->json([
            'message' => 'Kata sandi berhasil diperbarui.',
        ])->header('X-CSRF-TOKEN', csrf_token());
    }
}
