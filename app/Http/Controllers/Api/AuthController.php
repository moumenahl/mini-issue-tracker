<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterByAdminRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    protected $auth;

    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
    }

    /**
     * Register a new user (standard user registration).
     *
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(RegisterRequest $request)
    {
        $data = $this->auth->register($request->validated());

        return $this->successResponse([
            'user'  => $data['user'],
            'role'  => $data['role'],
            'token' => $data['token'],
        ], 'Registered as member', 201);
    }

    /**
     * Authenticate a user and return token on successful login.
     *
     * @param LoginRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request)
    {
        $data = $this->auth->login($request->validated());

        if (!$data) {
            return $this->unauthorizedResponse('Invalid credentials');
        }

        return $this->successResponse([
            'user'  => $data['user'],
            'roles' => $data['roles'],
            'token' => $data['token'],
        ], 'Login successful');
    }
}
