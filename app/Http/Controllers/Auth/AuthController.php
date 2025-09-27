<?php

namespace App\Http\Controllers\Auth;

use App\Http\Resources\UserResource;
use App\Mail\TwoFaCodeMail;
use App\Models\LoginCode;
use App\Models\BaseUser;
use App\Notifications\ChangePasswordNotification;
use App\Rules\StrongPassword;
use App\Traits\HelperTrait;
use App\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Psr\Http\Message\ServerRequestInterface;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

class AuthController extends AccessTokenController
{
    use AuthenticatesUsers;
    use Notifiable;
    use HelperTrait;

    public function login(ServerRequestInterface $request)
    {
        $response = $this->withErrorHandling(function () use ($request) {
            return $this->convertResponse(
                $this->server->respondToAccessTokenRequest($request, new GuzzleResponse())
            );
        });

        if ($response->getStatusCode() == Response::HTTP_OK) {
            $data = $request->getParsedBody();
            $user = User::whereEmail($data['username'])->first();
            $user->fully_authenticated = false;
            $user->last_login = now();
            $user->save();
        }

        return $response;
    }

    public function refreshToken(ServerRequestInterface $request)
    {
        return $this->withErrorHandling(function () use ($request) {
            return $this->convertResponse(
                $this->server->respondToAccessTokenRequest($request, new GuzzleResponse())
            );
        });
    }

    public function getTwoFactor(Request $request)
    {
        unset($request);

        $user = BaseUser::findOrFail(auth()->id());

        // remove old tokens
        $code = rand(1000, 9999);

        DB::beginTransaction();

        // remove used login codes
        $user->loginCode()->used()->delete();

        LoginCode::create([
            'user_id' => auth()->id(),
            'session_token' => auth()->user()->token()->id,
            'code' =>  $code,
            'used' => false
        ]);

        // send to user email
        Mail::to(Auth::user()->email)->send(new TwoFaCodeMail($code));

        //$user->notify(new TwoFactorNotification($user, $code));

        DB::commit();

        return new JsonResource(['Message' => 'Code has been sent to your email']);
    }

    public function verifyTwoFactor(Request $request)
    {
        $code = $request->validate(['code' => 'required|string|size:4'])['code'];

        // check that code is not exipired
        $user = BaseUser::findOrFail(auth()->id());

        $code = $user->loginCode()->notUsed()->whereCode($code)->whereSessionToken(auth()->user()->token()->id)->first();
        abort_if(!$code || $code->isExpired(), Response::HTTP_UNPROCESSABLE_ENTITY, 'Code is expired, Please request a new two factor code');

        DB::beginTransaction();

        // mark code as used
        $code->used = true;
        $code->save();

        $user->loginCode()->notUsed()->delete();

        // mark as fully authenticated
        $user->fully_authenticated = true;
        $user->last_login = now();
        $user->save();

        DB::commit();

        return new JsonResource(['Message' => 'Code has been verified']);
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $status = Password::sendResetLink($request->only('email'));
        return $status === Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }

    public function profile()
    {
        return new UserResource(auth()->user());
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'confirmed',new StrongPassword()]
        ]);

        $user = auth()->user();
        abort_unless(
            Hash::check($data['current_password'], $user->password),
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Current password does not match your existing password'
        );

        abort_if(
            Hash::check($data['new_password'], $user->password),
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'The new password has been used before please use a new one'
        );

        DB::beginTransaction();

        $user->password = Hash::make($request->new_password);
        $user->last_password_reset_date = now();
        $user->save();

        DB::commit();

        Notification::send($user, new ChangePasswordNotification($user));

        return new JsonResource($user);
    }
}
