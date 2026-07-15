<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\tbl_user; // Ensure the model is correctly imported

class WebsiteCheckSession
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user session exists
        if (!$request->session()->has('website_user_id')) {
            return redirect('/login')->with('error', 'Session expired. Please login again.');
        }

        // Fetch the stored session value from DB
        $dataverify = tbl_user::where('user_id', $request->session()->get('website_user_id'))
            ->pluck('current_login')
            ->first();

        // Validate session
        if ($dataverify && $request->session()->get('website_current_login') === $dataverify) {
            return $next($request); // Allow request
        }

        // If session mismatch, destroy session and redirect
        $request->session()->flush();
        return redirect('/login')->with('error', 'Session expired. Please login again.');
    }
}
