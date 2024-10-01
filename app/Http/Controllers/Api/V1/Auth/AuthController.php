<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\ApiController;
use App\Http\Resources\Api\V1\Roles\RoleListResource;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class AuthController extends ApiController
{
    /**
     * Login user with credentials.
     */
    public function login(Request $request)
    {
        try {
            // Attempt to authenticate the user
            $isAuthentic = Auth::attempt(
                ['email' => $request->email, 'password' => $request->password],
                $request->remember ?? false
            );

            if (!$isAuthentic) {
                throw ValidationException::withMessages(['password' => 'Invalid email or password! Please try again.']);
            }

            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->load('roles');
            $token = $user->createToken(config('app.name'))->plainTextToken;

            return $this->successResponse('Login successful!', [
                'user' => [
                    'name' => $user->name,
                    'designation' => $user->designation->name,
                    'roles' => RoleListResource::collection($user->roles),
                ],
                'token' => $token,
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return $this->internalErrorResponse($e, 'Oops! Unable to login.');
        }
    }

    /**
     * logout authenticated user
     */
    public function logout(Request $request)
    {
        Session::flush();
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse('Logout Successful!');
    }
}
