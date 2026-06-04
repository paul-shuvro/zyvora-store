<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CustomerExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly CustomerExperienceService $experience) {}

    public function showRegister(): View
    {
        return view('frontend.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();
        $this->experience->activity($user, $request, 'account_created', 'Created a Zyvora customer account.');

        return redirect()->route('dashboard')->with('success', 'Welcome to your Zyvora account.');
    }

    public function showLogin(): View
    {
        return view('frontend.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([...$credentials, 'is_admin' => false], $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'The provided credentials do not match our records.']);
        }

        $request->session()->regenerate();
        $this->experience->activity($request->user(), $request, 'signed_in', 'Signed in to the customer account.');

        return redirect()->intended(route('dashboard'))->with('success', 'You are signed in.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->experience->activity($user, $request, 'signed_out', 'Signed out of the customer account.');
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You are signed out.');
    }
}
