<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

use App\Models\Branch;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $branches = Branch::where('is_active', true)->get();
        return view('auth.login', compact('branches'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username'  => ['required', 'string'],
            'password'  => ['required', 'string'],
            'branch_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('branches', 'id')->where('is_active', true)],
        ]);

        $loginCredentials = [
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($loginCredentials, $request->boolean('remember'))) {
            if (!Auth::user()->canAccessBranch((int) $credentials['branch_id'])) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['username' => 'Invalid credentials or branch access.'])
                    ->withInput($request->only('username', 'branch_id'));
            }
            $request->session()->regenerate();
            
            // Store branch ID in session
            session(['branch_id' => $credentials['branch_id']]);
            
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['username' => 'Invalid credentials.'])->withInput($request->only('username', 'branch_id'));
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
