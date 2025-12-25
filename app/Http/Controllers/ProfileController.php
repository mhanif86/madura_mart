<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Umkm;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        if ($user->role !== 'owner') {
            abort(403);
        }
        
        $umkm = $user->umkm;
        if (!$umkm) {
            // Should verify if this ever happens given the check elsewhere, but good to handle
            $umkm = new Umkm(); // Empty model for form
        }

        return view('owner.profile.edit', compact('user', 'umkm'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'owner') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255', // User name
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'umkm_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'contact' => 'required|string|max:20',
        ]);

        // Update User
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update or Create UMKM
        $umkmData = [
            'name' => $request->umkm_name,
            'description' => $request->description,
            'address' => $request->address,
            'contact' => $request->contact,
        ];

        if ($user->umkm) {
            $user->umkm->update($umkmData);
        } else {
            $user->umkm()->create($umkmData);
        }

        return redirect()->route('owner.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
