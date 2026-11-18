<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request, ActivityLogger $logger)
    {
        $data = $request->validate(['email'=>'required|email|max:255','password'=>'required|string']);
        $key = 'login:'.hash('sha256', strtolower($data['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['success'=>false,'message'=>'Try again in '.RateLimiter::availableIn($key).' seconds.'], 429);
        }

        RateLimiter::hit($key, 60);
        if (! Auth::attempt($data + ['is_active'=>true], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email'=>'The credentials are incorrect or the account is inactive.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->user()->forceFill(['last_login_at'=>now()])->save();
        $logger->record('login', $request->user());
        return response()->json(['success'=>true,'message'=>'Signed in.','data'=>['url'=>route('dashboard')]]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255|unique:users,email',
            'password'=>['required','confirmed',Password::defaults()],
        ]);

        User::create($data);
        return response()->json(['success'=>true,'message'=>'Account created. You can now sign in.','data'=>['url'=>route('login')]]);
    }

    public function logout(Request $request, ActivityLogger $logger)
    {
        $logger->record('logout', $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['success'=>true,'message'=>'Signed out.','data'=>['url'=>route('login')]]);
    }
}
