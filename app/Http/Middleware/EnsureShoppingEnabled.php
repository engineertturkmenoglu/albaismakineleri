<?php

namespace App\Http\Middleware;

use App\Support\Site;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureShoppingEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Site::shoppingEnabled()) {
            if ($request->wantsJson()) {
                abort(403, 'Alışveriş şu anda kapalı.');
            }

            return redirect()->route('home')
                ->with('error', 'Alışveriş şu anda kapalı. Teklif almak için ürün sayfasından WhatsApp ile ulaşabilirsiniz.');
        }

        return $next($request);
    }
}
