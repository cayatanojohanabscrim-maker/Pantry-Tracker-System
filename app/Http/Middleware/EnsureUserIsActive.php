<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->is_active) {
            return $next($request);
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $message = 'Your account has been deactivated.';
        return $request->expectsJson() || $request->ajax()
            ? response()->json(['success'=>false,'message'=>$message], 401)
            : redirect()->route('login')->with('error', $message);
    }
}
