<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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
}
