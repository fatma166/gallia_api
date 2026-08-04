<?php
namespace App\Http\Middleware;
use Closure;
class RoleMiddleware { public function handle($request, Closure $next, ...$roles) { abort_unless($request->user() && in_array($request->user()->role, $roles), 403, 'لا تملك الصلاحية المطلوبة'); return $next($request); } }
