<?php

namespace App\Http\Controllers\Auth;

use App\Models\Agency;
use Illuminate\View\View;
use App\Enums\AgencyStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('pages.auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();


        if (auth()->user()->role_id == 2) {
         
            if (Auth::user()->agency->status == 'disabled' || Auth::user()->agency->status == 'disapproved') {
                Auth::guard('web')->logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect()->back()->with('invalid', 'Your account is disabled. Please contact the administrator.');
            } else if (Auth::user()->agency->status == 'pending') {
                Auth::guard('web')->logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect()->back()->with('invalid', 'Your account is not approved yet.');
            }

            if (Auth::user()->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }
            elseif(Auth::user()->agency == null){
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()->with('invalid', 'Your account releted profile is not found.');

            }
        }

        if (Auth::user()->role_id == 3) {
            if (Auth::user()->agent->agency->status == AgencyStatus::DISABLED->value) {
                Auth::guard('web')->logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect()->back()->with('invalid', 'Your agency account is disabled.');
            } elseif (Auth::user()->agent->agency->status == AgencyStatus::PENDING->value) {
                Auth::guard('web')->logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return redirect()->back()->with('invalid', 'Your account is not approved yet.');
            }elseif (Auth::user()->agent->agency->plan_expired_at < now()) {
                return redirect()->route('agency.revise.plan')->with('error', 'Your plan is expired. Please revise your plan.');
            }elseif(Auth::user()->agent ==null){
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()->with('invalid', 'Your account releted profile is not found.');

            }
        }



        $request->session()->regenerate();

        return redirect()->intended(auth()->user()->getRedirectRoute());
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
{
    // Logout the user
    Auth::guard('web')->logout();

    // Log current session state (before destroy)
    \Log::info('Session before destroy:', [
        'id' => $request->session()->getId(),
        'started' => $request->session()->isStarted(),
        'has_user_id' => $request->session()->has('user_id'),
    ]);

    // Invalidate the session
    $request->session()->invalidate();

    // Log session state (after destroy)
    \Log::info('Session after destroy:', [
        'id' => $request->session()->getId(),
        'started' => $request->session()->isStarted(),
    ]);

    // Regenerate CSRF token
    $request->session()->regenerateToken();

    return redirect('/');
}

}
