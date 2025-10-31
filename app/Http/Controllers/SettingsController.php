<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    /**
     * Display settings page.
     */
    public function index()
    {
        $user = auth()->user();

        return view('settings.index', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    /**
     * Generate new API key.
     */
    public function generateApiKey()
    {
        $user = auth()->user();

        $newApiKey = Str::random(32);
        $user->update(['api_key' => $newApiKey]);

        return back()->with('success', 'API Key baru berhasil di-generate!');
    }

    /**
     * Delete API key.
     */
    public function deleteApiKey()
    {
        $user = auth()->user();

        $user->update(['api_key' => null]);

        return back()->with('success', 'API Key berhasil dihapus!');
    }
}
