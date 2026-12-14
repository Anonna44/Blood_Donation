<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only hospital staff accounts may enter the hospital portal. */
class HospitalMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isHospital()) {
            abort(403, 'Hospital staff access only.');
        }

        if (!$user->hospital_id) {
            abort(403, 'Your account is not linked to a hospital yet. Please contact the blood bank admin.');
        }

        return $next($request);
    }
}
