<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterManagerRequest;
use App\Models\ManagerProfile;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuditLogger $auditLogger
    ) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isManager() && $user->isLocked()) {
                $this->auditLogger->loginBlocked($user, $request);

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('locked.support.form')->withErrors([
                    'email' => 'This account is locked after repeated failed sign-in attempts. Please contact the superadmin through the account recovery chat.',
                ])->with('locked_email', $user->email);
            }

            if (! $user->isActive()) {
                if ($user->isManager()) {
                    $this->auditLogger->loginBlocked($user, $request);
                }

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account has been suspended or deactivated. Please contact support.',
                ]);
            }

            if ($user->isManager()) {
                $user->resetFailedLoginAttempts();
                $this->auditLogger->loginSucceeded($user, $request);
            }

            if ($user->isSuperadmin()) {
                return redirect()->intended(route('superadmin.dashboard'));
            }

            return redirect()->intended(route('manager.dashboard'));
        }

        $errorMessage = 'The provided credentials do not match our records.';

        $attemptedManager = User::where('email', $credentials['email'])
            ->where('role', 'manager')
            ->first();

        if ($attemptedManager) {
            $this->auditLogger->loginFailed($attemptedManager, $credentials['email'], $request);

            $justLocked = $attemptedManager->registerFailedLoginAttempt();

            if ($justLocked) {
                $this->auditLogger->accountLocked($attemptedManager, $request);
                $errorMessage = 'Too many failed sign-in attempts. This account has been locked. Please use the account recovery chat to contact the superadmin.';
            } elseif ($attemptedManager->isLocked()) {
                $errorMessage = 'This account is locked. Please use the account recovery chat to contact the superadmin.';
            } else {
                $remaining = $attemptedManager->remainingLoginAttempts();
                if ($remaining <= 2) {
                    $errorMessage .= " {$remaining} attempt(s) remaining before this account is locked.";
                }
            }
        }

        return back()->withErrors([
            'email' => $errorMessage,
        ])->onlyInput('email');
    }

    public function showRegisterManager(): View
    {
        return view('auth.register_manager');
    }

    public function registerManager(RegisterManagerRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'password' => Hash::make($request->validated('password')),
                'role' => 'manager',
                'status' => 'active',
            ]);

            // Save credential document in protected storage (private local disk)
            $docPath = null;
            if ($request->hasFile('credential_document')) {
                $docPath = $request->file('credential_document')->store('credentials', 'local');
            }

            ManagerProfile::create([
                'user_id' => $user->id,
                'business_name' => $request->validated('business_name'),
                'contact_number' => $request->validated('contact_number'),
                'facebook_url' => $request->validated('facebook_url'),
                'business_email' => $request->validated('email'),
                'credential_document_path' => $docPath,
                'verification_status' => 'pending',
            ]);

            Auth::login($user);

            return $user;
        });

        $request->session()->regenerate();

        app(EmailVerificationService::class)->issueCodeFor($user);

        return redirect()->route('verify.email.show')->with('success', "Registration received! We emailed a 6-digit verification code to {$user->email} — enter it to verify your email. Portal tools unlock once you verify and the superadmin approves your account.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
