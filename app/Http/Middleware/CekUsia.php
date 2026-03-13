<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekUsia
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->input('usia') < 18) {
            return redirect('/forbidden');
        }

        return $next($request);
    }
}
