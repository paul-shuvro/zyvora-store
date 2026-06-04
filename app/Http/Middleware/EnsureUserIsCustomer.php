<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        if ($request->user()->is_admin) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Admin accounts must use the admin workspace.');
        }

        return $next($request);
    }
}
