<?php

namespace App\Feature\V1\Authentication;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

final class AuthController
{
    public function __construct() {}

    public function __invoke(Request $request, AuthService $authService)
    {
        $validator = Validator::make(
            $request->only(['username', 'password']),
            [
                'username' => 'required|string',
                'password' => 'required|string'
            ],
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Could not login due to invalid credentials'
            ], 422);
        }

        $isAuthenticated = $authService->authenticate(credentials: $validator->validated());

        if (! $isAuthenticated) {
            return response()->json([
                'status' => false,
                'message' => 'Could not login due to invalid credentials',
            ], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Logged-in successfully'
        ], 200);
    }
}
