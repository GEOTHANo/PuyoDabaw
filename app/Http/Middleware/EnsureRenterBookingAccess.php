<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRenterBookingAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $reference = $request->route('reference');

        if (! $reference) {
            return redirect()->route('bookings.access');
        }

        $sessionKey = 'renter_authorized_'.$reference;

        if (! $request->session()->has($sessionKey)) {
            return redirect()->route('bookings.access', ['reference' => $reference])
                ->with('info', 'Please enter your access code sent to your email to view this reservation.');
        }

        return $next($request);
    }
}
