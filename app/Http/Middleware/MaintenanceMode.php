<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

class MaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if maintenance mode is enabled
        $isMaintenance = Setting::where('key', 'maintenance_mode')->value('value');

        if ($isMaintenance) {
            // Allow admin routes, login routes, and other essential auth routes
            if ($request->is('admin*') || 
                $request->is('login') || 
                $request->is('logout') || 
                $request->is('two-factor-challenge') ||
                $request->is('livewire/*')) { // Allow Livewire updates (needed for login forms etc)
                 return $next($request);
            }
            
            // Allow authenticated admins/employees
            if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isEmployee())) {
                return $next($request);
            }

            // Return maintenance view
            $facebookLink = Setting::where('key', 'maintenance_facebook_link')->value('value');
            return response()->view('maintenance', compact('facebookLink'), 503);
        }

        return $next($request);
    }
}
