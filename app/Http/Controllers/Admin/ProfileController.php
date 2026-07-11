<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProfileSetting;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = ProfileSetting::first();
        return view('admin.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = ProfileSetting::first();

        $request->validate([
            'nickname' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'headline_id' => 'required|string',
            'headline_en' => 'required|string',
            'email' => 'required|email',
            'photo_profile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'photo_about' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except(['photo_profile', 'photo_about', '_token', '_method']);

        // Konversi string yang dipisah koma menjadi array
        $data['roles_id'] = array_map('trim', explode(',', $request->roles_id));
        $data['roles_en'] = array_map('trim', explode(',', $request->roles_en));
        $data['tech_skills'] = array_map('trim', explode(',', $request->tech_skills));
        $data['soft_skills_id'] = array_map('trim', explode(',', $request->soft_skills_id));
        $data['soft_skills_en'] = array_map('trim', explode(',', $request->soft_skills_en));

        // Handle Upload Foto Profile
        if ($request->hasFile('photo_profile')) {
            if ($profile->photo_profile && $profile->photo_profile !== 'default_profile.jpg') {
                Storage::disk('public')->delete($profile->photo_profile);
            }
            $data['photo_profile'] = $request->file('photo_profile')->store('profile', 'public');
        }

        // Handle Upload Foto About
        if ($request->hasFile('photo_about')) {
            if ($profile->photo_about && $profile->photo_about !== 'default_about.jpg') {
                Storage::disk('public')->delete($profile->photo_about);
            }
            $data['photo_about'] = $request->file('photo_about')->store('profile', 'public');
        }

        $profile->update($data);

        return redirect()->back()->with('success', 'Data Profil dan About berhasil diperbarui!');
    }
}
