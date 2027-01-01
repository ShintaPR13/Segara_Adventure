<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
                if (! $request->user()) {
            return redirect()->route('admin.login');
        }

        abort_unless($request->user()->role === 'admin', 403, 'Halaman ini khusus admin.');

        return $next($request);
    }
}
