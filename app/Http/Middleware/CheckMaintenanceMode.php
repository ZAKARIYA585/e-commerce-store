<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Setting::getValue('maintenance_mode', false)) {
            return $next($request);
        }

        if ($this->shouldBypass($request)) {
            return $next($request);
        }

        return response()->view('maintenance', [
            'message' => Setting::getValue('maintenance_message', 'We are improving the store experience. Please check back shortly.'),
        ], 503);
    }

    private function shouldBypass(Request $request): bool
    {
        if ($request->user()?->isAdmin()) {
            return true;
        }

        return $request->is(
            'admin',
            'admin/*',
            'login',
            'logout',
            'register',
            'forgot-password',
            'reset-password',
            'reset-password/*',
            'confirm-password',
            'verify-email',
            'verify-email/*',
            'email/verification-notification',
            'storage/*',
            'up'
        );
    }
}
