<?php 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        /**
         * Handle user login attempt.
         * Attempts authentication, assigns default role if needed,
         * and redirects to dashboard. Returns error on failure.
         */
        try {
            if (Auth::attempt($request->only('email', 'password'))) {
                $request->session()->regenerate();

                // get logged-in user
                $user = Auth::user();

                // assign default role only if no roles exist
                if ($user->roles->isEmpty()) {
                    $user->assignRole('Super Admin');
                    app()[PermissionRegistrar::class]->forgetCachedPermissions();
                }
                return redirect()->intended('dashboard');
            }

            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        } catch (\Exception $e) {
            dd($e);
            // Log the error or handle as needed
            return back()->withErrors([
                'email' => 'An error occurred during login.'
            ]);
        }
    }


    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
