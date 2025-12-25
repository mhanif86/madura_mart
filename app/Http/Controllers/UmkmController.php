<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Umkm;
use Illuminate\Support\Facades\Auth;

class UmkmController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $umkms = Umkm::with('user')->get();
            return view('admin.umkms.index', compact('umkms'));
        }
        abort(403);
    }

    public function create()
    {
        if (Auth::user()->role === 'owner' && !Auth::user()->umkm) {
            return view('owner.umkm.create');
        }
        return redirect()->route('owner.dashboard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Auth::user()->umkm()->create($request->all());

        return redirect()->route('owner.dashboard')->with('success', 'UMKM Profile created successfully.');
    }

    public function edit(Umkm $umkm)
    {
        if (Auth::user()->id !== $umkm->user_id) {
            abort(403);
        }
        return view('owner.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        if (Auth::user()->id !== $umkm->user_id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $umkm->update($request->all());

        return redirect()->route('owner.dashboard')->with('success', 'UMKM Profile updated successfully.');
    }

    public function destroy(Umkm $umkm)
    {
        if (Auth::user()->role === 'admin') {
            $umkm->delete();
            return back()->with('success', 'UMKM deleted successfully.');
        }
        abort(403);
    }
}
