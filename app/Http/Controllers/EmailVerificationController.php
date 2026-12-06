<?php

namespace App\Http\Controllers;

use App\Services\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function show(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail() || ! $user->isManager()) {
            return redirect()->route($user->isSuperadmin() ? 'superadmin.dashboard' : 'manager.dashboard');
        }

        return view('manager.verify_email', [
            'maskedEmail' => $this->maskEmail($user->email),
        ]);
    }

    public function check(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('manager.dashboard');
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ], [
            'code.regex' => 'The verification code must be 6 digits.',
        ]);

        $service = app(EmailVerificationService::class);

        if ($service->verifyCode($user, $data['code'])) {
            $message = $user->managerProfile?->isVerified()
                ? 'Email verified — you are all set! You can start managing your properties.'
                : 'Email verified! Your account is still pending superadmin approval — portal tools unlock once you are approved.';

            return redirect()->route('manager.dashboard')->with('success', $message);
        }

        return back()->withErrors(['code' => 'The verification code is incorrect or has expired. Please check your inbox or request a new code.']);
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('manager.dashboard');
        }

        $service = app(EmailVerificationService::class);

        if ($service->resendCodeFor($user)) {
            return back()->with('success', "A new verification code was emailed to {$user->email}.");
        }

        return back()->with('warning', 'A verification code was already sent recently. Please wait a minute before requesting another one.');
    }

    private function maskEmail(string $email): string
    {
        $at = strpos($email, '@');

        if ($at === false) {
            return $email;
        }

        return substr($email, 0, 1).str_repeat('*', max(3, $at - 1)).substr($email, $at);
    }
}
