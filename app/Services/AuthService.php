<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register a new user (no roles assigned).
     */
    public function register(array $data)
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Create Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Register a user by admin (no roles or permissions involved).
     */
    public function registerByAdmin(array $data)
    {
        $authUser = auth()->user();

        if (!$authUser) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Unauthorized.');
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            DB::commit();

            return [
                'user' => $user,
            ];
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to register user by admin: ' . $e->getMessage());
        }
    }

    /**
     * Login a user and return Sanctum token.
     */
    public function login(array $data)
    {
        if (!Auth::attempt($data)) {
            return null;
        }

        $user = Auth::user();

        return [
            'user'  => $user,
            'token' => $user->createToken('auth_token')->plainTextToken,
        ];
    }
}
