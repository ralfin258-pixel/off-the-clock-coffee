<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();

        return view('admin.company-profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'tentang' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:30',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profile = CompanyProfile::first();

        if (!$profile) {
            $profile = new CompanyProfile();
        }

        if ($request->hasFile('gambar')) {
            if ($profile->gambar && str_starts_with($profile->gambar, 'company-profile/')) {
                Storage::disk('public')->delete($profile->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('company-profile', 'public');
        }

        $profile->fill($validated);
        $profile->save();

        return redirect()->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
