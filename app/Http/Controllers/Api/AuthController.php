<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required_without:full_name|string|max:150',
            'full_name' => 'required_without:name|string|max:150',
            'email' => 'required|email|max:190|unique:users,email',
            'phone' => 'nullable|string|max:30|unique:users,phone',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $name = $data['full_name'] ?? $data['name'];
        $password = Hash::make($data['password']);

        $payload = [
            'name' => $name,
            'email' => $data['email'],
            'password' => $password,
            'role' => 'member',
            'status' => 'active',
        ];

        foreach ([
            'uuid' => (string) Str::uuid(),
            'full_name' => $name,
            'phone' => $data['phone'] ?? null,
            'password_hash' => $password,
        ] as $column => $value) {
            if (Schema::hasColumn('users', $column)) {
                $payload[$column] = $value;
            }
        }

        $user = User::create($payload);

        return response()->json([
            'message' => 'تم تسجيل العضو بنجاح',
            'token' => $user->createToken('member')->plainTextToken,
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();
        $hash = $user?->password ?: ($user?->password_hash ?? null);

        if (! $user || ! $hash || ! Hash::check($data['password'], $hash)) {
            return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 422);
        }

        if (Schema::hasColumn('users', 'status') && in_array($user->status, ['suspended', 'archived'], true)) {
            return response()->json(['message' => 'هذا الحساب غير متاح حالياً'], 403);
        }

        if (Schema::hasColumn('users', 'last_login_at')) {
            $user->forceFill(['last_login_at' => now()])->save();
        }

        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح',
            'token' => $user->createToken('frontend')->plainTextToken,
            'user' => $user->fresh(),
        ]);
    }

    public function me(Request $request)
    {
        return $request->user();
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
