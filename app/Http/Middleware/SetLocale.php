<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->route('locale') ?? 'fa';
        if (!in_array($locale, ['fa', 'en'])) {
            $locale = 'fa';
        }
        app()->setLocale($locale);
        return $next($request);
    }
}