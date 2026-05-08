<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    protected $role;

    public function __construct($role = null)
    {
        $this->role = $role;
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role = null): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $role = $role ?: $this->role;

        if ($role === 'SysAdmin' && !$request->user()->isSysAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($role === 'ServerHubAdmin' && !$request->user()->isServerHubAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
