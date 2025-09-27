<?php

namespace App\Http\Middleware;

use App\Models\BaseUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckTwoFactor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //check if logged in i.e token has been issued
        abort_unless(Auth::check(), Response::HTTP_UNAUTHORIZED, 'User is not logged in');

        $user = BaseUser::find(Auth::user()->id);

        abort_unless(
            $user->fully_authenticated,
            Response::HTTP_FORBIDDEN,
            'User is not fully authenticated, Please complete two factor authentication'
        );

        return $next($request);
    }
}
