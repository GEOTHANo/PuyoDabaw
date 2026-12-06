<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureManagerIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isManager()) {
            if (! $user->hasVerifiedEmail()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Please verify your email address using the 6-digit code we emailed you before using the portal.',
                    ], 403);
                }

                return redirect()->route('verify.email.show')->with('warning', 'Please verify your email address. Enter the 6-digit verification code we emailed you before using the portal.');
            }

            $profile = $user->managerProfile;

            if (! $profile || ! $profile->isVerified()) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Your manager account verification is still pending review by the platform superadmin.',
                    ], 403);
                }

                return redirect()->route('manager.dashboard')->with('warning', 'Your manager account credentials are currently pending review by the superadmin. You will be able to manage properties once approved.');
            }
        }

        return $next($request);
    }
}
