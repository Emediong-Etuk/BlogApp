<?php

namespace App\Support\Services;

use Illuminate\Http\JsonResponse;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SignupRequest;
use App\Notifications\WelcomeNotice;
use Illuminate\Support\Facades\Auth;
use App\Support\Services\BaseService;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\OauthLoginRequest;
use App\Notifications\VerifyEmailNotice;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Requests\VerifyEmailRequest;
use App\Support\Repositories\UserRepository;
use App\Http\Requests\ValidateTokenRequest;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PasswordResetInfoNotice;
use App\Notifications\PasswordResetTokenNotice;
use App\Http\Requests\PasswordResetTokenRequest;

class AuthService extends BaseService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private readonly UserRepository $userRepository)
    {
        //
    }

    public function signup(SignupRequest $request): JsonResponse
    {
        $token = $this->generateToken();
        $expiryTime = 900; 

        Cache::put("EMAIL_VERIFICATION_TOKEN_$request->email", $token, $expiryTime);

        Notification::route('mail', $request->email)->notify(new VerifyEmailNotice($token, $expiryTime));

        return $this->successResponse("a token has been sent to your email , $request->email for verification");
    }

    public function verifyEmail(VerifyEmailRequest $request): JsonResponse
    {
        $expiryTime = now()->addWeek();

        $user = $this->userRepository->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'username' => explode('@', $request->email)[0]
        ]);

        $user->notify(new WelcomeNotice($request->name));
        Auth::login($user);
        $token = $user->createToken('Auth Token', ['can-access-user'], $expiryTime);

        return $this->successResponse(
            data: [
                'token' => $token->plainTextToken,
                'token_expiry_time' => $expiryTime,
                'user' => $user->refresh(),
            ]
        );
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = $request->user();
        $expiryTime = now()->addWeek();
        $token = $user->createToken('Auth token', ['can-access-user'], $expiryTime);

        return $this->successResponse(
            'Login successful',
            [
                'token' => $token->plainTextToken,
                'user' => $user->refresh()
            ]
        );
    }

    public function oauthLogin(OauthLoginRequest $request): JsonResponse
    {
        $socialiteUser = Socialite::driver($request->provider)->userFromToken($request->token);

        $user = $this->userRepository->firstOrCreate(
            [
                'email' => $socialiteUser->getEmail(),
            ],
            [
                'email' => $socialiteUser->getEmail(),
                'name' => $socialiteUser->getName(),
                'username' => $socialiteUser->getName() ?? explode('@', $socialiteUser->getEmail())[0],
            ]
        );

        Auth::login($user);
        $token = $user->createToken('Auth Token', ['can-access-user'], now()->addWeek());

        return $this->successResponse(
            'Login successful',
            [
                'token' => $token->plainTextToken,
                'user' => $user->refresh()
            ]
        );
    }

    public function getPasswordResetToken(PasswordResetTokenRequest $request): JsonResponse
    {
        $token = $this->generateToken();
        $expiryTime = 900;

        $user = $this->userRepository->findByEmail($request->email);

        if (! is_null($user)) {

            Cache::put("PASSWORD_RESET_TOKEN_$request->email", $token, $expiryTime);
        }
        $user->notify(new PasswordResetTokenNotice($token, $expiryTime));

        return $this->successResponse(
            'Reset passsword token has been sent',
            [
                'email' => $request->email
            ]
        );
    }

    public function validateResetToken(ValidateTokenRequest $request)
    {
        $user=$this->userRepository->findByEmail($request->email);
        $this->userRepository->update($user->id, ['password' => $request->password]);

        $user->notify(new PasswordResetInfoNotice());

        return $this->successResponse(
            'Password reset successfully',
        );
    }

    public function generateToken($length = 4): int
    {
        $min = intval(pow(10, $length - 1));
        $max = intval(pow(10, $length) - 1);

        return rand($min, $max);
    }
}
