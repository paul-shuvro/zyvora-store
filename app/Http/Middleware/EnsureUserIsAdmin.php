<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('admin.login');
        }

        if (! $request->user()->is_admin) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()
                ->route('admin.login')
                ->with('error', 'Please sign in with an admin account to continue.');
        }

        return $next($request);
    }
}
