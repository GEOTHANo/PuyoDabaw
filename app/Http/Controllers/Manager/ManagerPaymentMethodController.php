<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreManagerPaymentMethodRequest;
use App\Models\ManagerPaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ManagerPaymentMethodController extends Controller
{
    public function index(Request $request): View
    {
        $methods = $request->user()->managerPaymentMethods()->latest()->get();

        return view('manager.payment_methods.index', compact('methods'));
    }

    public function create(): View
    {
        return view('manager.payment_methods.create');
    }

    public function store(StoreManagerPaymentMethodRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['manager_id'] = $request->user()->id;

        if ($request->hasFile('qr_code')) {
            $validated['qr_code_path'] = $request->file('qr_code')->store('qr_codes', 'public');
        }

        ManagerPaymentMethod::create($validated);

        return redirect()->route('manager.payment-methods.index')->with('success', 'Payment method added successfully.');
    }

    public function edit(Request $request, ManagerPaymentMethod $paymentMethod): View
    {
        if ($paymentMethod->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        return view('manager.payment_methods.edit', ['method' => $paymentMethod]);
    }

    public function update(StoreManagerPaymentMethodRequest $request, ManagerPaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        $validated = $request->validated();

        if ($request->hasFile('qr_code')) {
            if ($paymentMethod->qr_code_path && ! str_starts_with($paymentMethod->qr_code_path, 'http')) {
                Storage::disk('public')->delete($paymentMethod->qr_code_path);
            }
            $validated['qr_code_path'] = $request->file('qr_code')->store('qr_codes', 'public');
        }

        $paymentMethod->update($validated);

        return redirect()->route('manager.payment-methods.index')->with('success', 'Payment method updated successfully.');
    }

    public function toggleStatus(Request $request, ManagerPaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        $newStatus = $paymentMethod->status === 'active' ? 'inactive' : 'active';
        $paymentMethod->update(['status' => $newStatus]);

        return back()->with('success', "Payment method is now {$newStatus}.");
    }

    public function destroy(Request $request, ManagerPaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        // If payment method has associated historical payments, keep it or deactivate it
        if ($paymentMethod->payments()->exists()) {
            return back()->with('error', 'Cannot delete a payment method that has historical payment records. You can deactivate it instead.');
        }

        if ($paymentMethod->qr_code_path && ! str_starts_with($paymentMethod->qr_code_path, 'http')) {
            Storage::disk('public')->delete($paymentMethod->qr_code_path);
        }

        $paymentMethod->delete();

        return redirect()->route('manager.payment-methods.index')->with('success', 'Payment method removed.');
    }
}
