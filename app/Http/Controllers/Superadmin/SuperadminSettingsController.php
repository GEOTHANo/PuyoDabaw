<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ManagerProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SuperadminSettingsController extends Controller
{
    /**
     * Show the superadmin user settings page.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $otherActiveSuperadminsCount = User::where('role', 'superadmin')
            ->where('status', 'active')
            ->whereKeyNot($user->id)
            ->count();

        return view('superadmin.settings.edit', compact('user', 'otherActiveSuperadminsCount'));
    }

    /**
     * Update the superadmin's account details, role, and status specifications.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['superadmin', 'manager'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ]);

        $hasOtherActiveSuperadmin = User::where('role', 'superadmin')
            ->where('status', 'active')
            ->whereKeyNot($user->id)
            ->exists();

        if (! $hasOtherActiveSuperadmin && ($validated['role'] !== 'superadmin' || $validated['status'] !== 'active')) {
            $errors = [];

            if ($validated['role'] !== 'superadmin') {
                $errors['role'] = 'You cannot change the role of the only active superadmin account.';
            }

            if ($validated['status'] !== 'active') {
                $errors['status'] = 'You cannot deactivate or suspend the only active superadmin account.';
            }

            return back()->withErrors($errors)->withInput();
        }

        DB::transaction(function () use ($user, $validated): void {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'status' => $validated['status'],
            ]);

            if ($validated['role'] === 'manager') {
                ManagerProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'business_email' => $validated['email'],
                        'verification_status' => 'verified',
                    ]
                );
            }
        });

        if ($validated['status'] !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('warning', 'Your account status was changed and you have been signed out.');
        }

        if ($validated['role'] === 'manager') {
            return redirect()->route('manager.dashboard')->with('success', 'Account role updated to Host Manager.');
        }

        return redirect()->route('superadmin.settings.edit')->with('success', 'Account settings updated successfully.');
    }

    /**
     * Update the superadmin's account password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('superadmin.settings.edit')->with('success', 'Password updated successfully.');
    }
}
