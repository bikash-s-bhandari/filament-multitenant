<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Filament\Facades\Filament;

class TrackLastStore
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = Filament::getTenant();

        if ($tenant && auth()->hasUser()) {
            $user = auth()->user();

            // Store switch bhayo bhane update garnu
            if ($user->last_store_id !== $tenant->id) {
                $user->updateQuietly(['last_store_id' => $tenant->id]);
                // updateQuietly = events fire hudaina, timestamps update hudaina
            }
        }


        return $next($request);
    }
}
