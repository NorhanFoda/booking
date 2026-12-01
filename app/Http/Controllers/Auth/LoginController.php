<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends BaseApiController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginRequest $request)
    {
        if (!Auth::attempt($request->validated())) {
            return $this->error();
        }

        $user = Auth::user();
        return $this->success(
            message: 'Welcome back!',
            data: [
                'user' => $user,
                'token' => $user->createToken('auth-token')->plainTextToken
            ]
        );
    }
}
