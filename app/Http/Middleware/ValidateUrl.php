<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next): Response
    {
        $url = $request->input('url');

        // in case url is wrong go to homepage
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->view('welcome', ['error' => 'Invalid URL']);
        }

        return $next($request);
    }
}
