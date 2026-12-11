<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminCompanyProfileController extends Controller
{
    public function index()
    {
        $profiles = CompanyProfile::all();
        return view('admin.profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.profiles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'brand_name' => ['required', 'string', 'max:100'],
            'about_short' => ['required', 'string'],
            'about_detail' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'operational_hours' => ['required', 'string', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/uploads/profile'), $filename);
            $validated['logo'] = 'images/uploads/profile/' . $filename;
        }

        CompanyProfile::create($validated);

        return redirect()->route('admin.profiles.index')->with('success', 'Data profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $profile)
    {
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, CompanyProfile $profile)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'brand_name' => ['required', 'string', 'max:100'],
            'about_short' => ['required', 'string'],
            'about_detail' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'operational_hours' => ['required', 'string', 'max:150'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($profile->logo && str_starts_with($profile->logo, 'images/uploads/') && File::exists(public_path($profile->logo))) {
                File::delete(public_path($profile->logo));
            }
            $file = $request->file('logo');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/uploads/profile'), $filename);
            $validated['logo'] = 'images/uploads/profile/' . $filename;
        } else {
            unset($validated['logo']);
        }

        $profile->update($validated);

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $profile)
    {
        if ($profile->logo && str_starts_with($profile->logo, 'images/uploads/') && File::exists(public_path($profile->logo))) {
            File::delete(public_path($profile->logo));
        }

        $profile->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'Data profil perusahaan berhasil dihapus.');
    }
}