<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\OrderItem;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;


class ApplyTenantScopes
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        OrderItem::addGlobalScope(
            'tenant',
            fn (Builder $query) => $query->whereHas('order', fn ($q) =>
                $q->where('store_id', Filament::getTenant()?->id)
            )
        );

        return $next($request);
    }
}
