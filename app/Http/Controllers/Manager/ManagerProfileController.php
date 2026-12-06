<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ManagerProfileController extends Controller
{
    /**
     * Show the manager's editable profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = $user->managerProfile()->firstOrCreate(['user_id' => $user->id]);

        return view('manager.profile.edit', compact('user', 'profile'));
    }

    /**
     * Update the manager's account details and business profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->managerProfile()->firstOrCreate(['user_id' => $user->id]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'business_name' => ['nullable', 'string', 'max:200'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'business_email' => ['nullable', 'email', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        DB::transaction(function () use ($request, $user, $profile, $validated) {
            $user->update(['name' => $validated['name']]);

            $profileData = [
                'business_name' => $validated['business_name'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'facebook_url' => $validated['facebook_url'] ?? null,
                'business_email' => $validated['business_email'] ?? null,
            ];

            if ($request->hasFile('avatar')) {
                if ($profile->avatar_path && ! str_starts_with($profile->avatar_path, 'http')) {
                    Storage::disk('public')->delete($profile->avatar_path);
                }

                $profileData['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
            }

            $profile->update($profileData);
        });

        return redirect()->route('manager.profile.edit')->with('success', 'Your profile has been updated successfully.');
    }
}
