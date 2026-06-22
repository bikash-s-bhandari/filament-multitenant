<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVendorIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('filament.vendor.auth.login');
        }

        // No vendor record at all → not a vendor
        if (! $user->vendor) {
            abort(403, 'You do not have a vendor account.');
        }

        // Vendor exists but is pending
        if ($user->vendor->isPending()) {
            abort(403, 'Your vendor application is under review. Please wait for admin approval.');
        }

        // Vendor was rejected
        if ($user->vendor->status === 'rejected') {
            $reason = $user->vendor->rejection_reason ?? 'No reason provided.';
            abort(403, "Your vendor application was rejected. Reason: {$reason}");
        }

        return $next($request);
    }
}
