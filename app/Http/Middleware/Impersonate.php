<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Impersonate
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('impersonate_id')) {
            $impersonatedId = (int) $request->session()->get('impersonate_id');
            $impersonated = User::find($impersonatedId);

            if ($impersonated) {
                // Preserve the original admin id for later “stop”
                if (! $request->session()->has('impersonator_id') && auth()->check()) {
                    $request->session()->put('impersonator_id', auth()->id());
                }

                // Swap the currently authenticated user for this request
                auth()->setUser($impersonated);
            } else {
                // Clean up if user no longer exists
                $request->session()->forget(['impersonate_id', 'impersonator_id']);
            }
        }

        return $next($request);
    }
}
