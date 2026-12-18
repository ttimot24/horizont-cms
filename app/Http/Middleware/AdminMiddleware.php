<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

        if ($request->user()->isAdmin() && $request->user()->isActive()) {
            return $next($request);
        }

        if ($request->is('api/*')) {
            return response()->json(['message' => 'Permission denied!'], 403);
        }

        Auth::logout();

        return redirect()->back();
    }
}
