<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureGuestSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('website_unknown_user')) {
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $charactersLength = strlen($characters);
            $randomString = '';

            for ($i = 0; $i < 30; $i++) {
                $randomString .= $characters[random_int(0, $charactersLength - 1)];
            }

            $request->session()->put('website_unknown_user', $randomString);
        }

        return $next($request);
    }
}
