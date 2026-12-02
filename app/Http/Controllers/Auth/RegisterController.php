<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\RegisterationException;
use App\Http\Controllers\BaseApiController;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends BaseApiController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(RegisterRequest $request)
    {
        try {
            $user = DB::transaction(function () use ($request) {
                $user = User::create($request->validated());
                Auth::login($user);

                return $user;
            });

            return $this->success(
                data: [
                    'user' => $user,
                    'token' => $user->createToken('auth-token')->plainTextToken,
                ]
            );
        } catch (RegisterationException $e) {
            return $this->error(message: $e->getMessage());
        }
    }
}
