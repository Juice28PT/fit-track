<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if($user && !$user->hasCompletedFitnessProfile()) {
            return redirect()->route('profile.edit')
                             ->with('warning', 'Please complete your fitness profile before proceeding.');
        }

        return $next($request);
    }
}
