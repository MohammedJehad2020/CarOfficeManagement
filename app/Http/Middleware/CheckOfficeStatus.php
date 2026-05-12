<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckOfficeStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if(Auth::guard('office')->user()->status == 'Disabled'){
            if (Auth::attempt(['email' => request('email'), 'password' => request('password'),'status' => 'Disabled'])) {
            return apiResponse(null,false,[],t('Your Account is suspended, please contact Admin.'), 401);
        }
        return $next($request);
    }
}
