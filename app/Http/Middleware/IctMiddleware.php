<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ict;

use Illuminate\Support\Facades\Auth;


class IctMiddleware
{
    public function handle(Request $request, Closure $next)
    {
         // Fetch all products
          $email = Auth::id();
        $ict = ict::where('email', $email)->get();

        // Pass filtered data to the controller
        $request->merge(['ict' => $ict]);
        // Check if the user is authenticated as ksg user
        if (Auth::guard('ict')->check()) {
            return $next($request);
        }

        // Redirect to login page for admin
        return redirect()->route('ict')->with('error', 'Unauthorized access.');
    }
}
