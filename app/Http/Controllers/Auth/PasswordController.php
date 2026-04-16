<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Auth;
class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
   public function update(Request $request): RedirectResponse
{
    $validated = $request->validateWithBag('updatePassword', [
        'current_password' => ['required', 'current_password'],
        'password' => ['required', Password::defaults(), 'confirmed'],
    ]);

    // Update password
    $request->user()->update([
        'password' => Hash::make($validated['password']),
    ]);

    // Log out the user
    Auth::logout();

    // Redirect to login page with a success message
    return redirect()->route('login')->with('status', 'Password updated successfully.');
}
}
