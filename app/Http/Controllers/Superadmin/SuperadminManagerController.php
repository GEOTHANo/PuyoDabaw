<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ManagerProfile;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperadminManagerController extends Controller
{
    public function __construct(
        protected AuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        $query = User::with(['managerProfile', 'managedUnits'])
            ->where('role', 'manager');

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('verification')) {
            $verification = $request->query('verification');
            $query->whereHas('managerProfile', function ($q) use ($verification) {
                $q->where('verification_status', $verification);
            });
        }

        $managers = $query->latest()->paginate(15)->withQueryString();

        return view('superadmin.managers.index', compact('managers'));
    }

    public function create(): View
    {
        return view('superadmin.managers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'business_name' => ['nullable', 'string', 'max:200'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'verification_status' => ['required', 'in:verified,pending,rejected'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'credential_document' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:10240'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'manager',
                'status' => $validated['status'],
            ]);

            // Superadmin-created hosts supply their email directly, so skip the code check.
            $user->forceFill(['email_verified_at' => now()])->save();

            $docPath = null;
            if ($request->hasFile('credential_document')) {
                $docPath = $request->file('credential_document')->store('credentials', 'local');
            }

            ManagerProfile::create([
                'user_id' => $user->id,
                'business_name' => $validated['business_name'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'facebook_url' => $validated['facebook_url'] ?? null,
                'business_email' => $validated['email'],
                'credential_document_path' => $docPath,
                'verification_status' => $validated['verification_status'],
            ]);
        });

        return redirect()->route('superadmin.managers.index')->with('success', 'Host manager added successfully!');
    }

    public function show(User $manager): View
    {
        if (! $manager->isManager()) {
            abort(404);
        }

        $manager->load([
            'managerProfile',
            'managedUnits.unitType',
            'managerPaymentMethods',
            'managedUnits.bookings',
        ]);

        return view('superadmin.managers.show', compact('manager'));
    }

    /**
     * Safely download private credential document from protected storage.
     */
    public function downloadCredential(User $manager): StreamedResponse|RedirectResponse
    {
        $profile = $manager->managerProfile;

        if (! $profile || ! $profile->credential_document_path) {
            return back()->with('error', 'No credential document uploaded for this manager.');
        }

        if (! Storage::disk('local')->exists($profile->credential_document_path)) {
            return back()->with('error', 'Credential document file not found in protected storage.');
        }

        return Storage::disk('local')->download($profile->credential_document_path);
    }

    public function updateVerification(Request $request, User $manager): RedirectResponse
    {
        $request->validate([
            'verification_status' => ['required', 'in:verified,rejected,pending'],
        ]);

        $profile = $manager->managerProfile;
        if (! $profile) {
            return back()->with('error', 'Manager profile not found.');
        }

        $profile->update([
            'verification_status' => $request->input('verification_status'),
        ]);

        return back()->with('success', "Manager verification status updated to {$request->input('verification_status')}.");
    }

    public function updateStatus(Request $request, User $manager): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);

        $manager->update([
            'status' => $request->input('status'),
        ]);

        return back()->with('success', "Manager account status updated to {$request->input('status')}.");
    }

    public function unlock(Request $request, User $manager): RedirectResponse
    {
        if (! $manager->isManager()) {
            abort(404);
        }

        if (! $manager->isLocked()) {
            return back()->with('status', 'That account is not locked.');
        }

        $manager->unlockAccount();
        $this->auditLogger->accountUnlocked($manager, $request, $request->user());

        return back()->with('success', "{$manager->name}'s account has been unlocked.");
    }
}
