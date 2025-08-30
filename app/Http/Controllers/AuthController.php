<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\SignupRequest;
use App\Support\Services\AuthService;
use App\Http\Requests\OauthLoginRequest;
use App\Http\Requests\VerifyEmailRequest;
use App\Http\Requests\ValidateTokenRequest;
use App\Http\Requests\PasswordResetTokenRequest;

class AuthController extends Controller
{
    //
    public function __construct(private readonly AuthService $authService){}

    public function signup(SignupRequest $request):JsonResponse
    {
        return $this->authService->signup($request);
    }

    public function verifyemail(VerifyEmailRequest $request):JsonResponse
    {
        return $this->authService->verifyEmail($request);
    }

    public function login(LoginRequest $request):JsonResponse
    {
        return $this->authService->login($request);
    }

    public function oauthLogin(OauthLoginRequest $request):JsonResponse
    {
        return $this->authService->oauthLogin($request);
    }

    public function getPasswordResetToken(PasswordResetTokenRequest $request):JsonResponse
    {
        return $this->authService->getPasswordResetToken($request);
    }

    public function validateResetToken(ValidateTokenRequest $request):JsonResponse
    {
        return $this->authService->validateResetToken($request);
    }
}
