<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('Admin/Profile', [
            'profile' => CompanyProfile::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'about' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'founded_year' => ['nullable', 'integer', 'min:1900', 'max:'.now()->year],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'string', 'max:150'],
            'bank' => ['nullable', 'string'],
            'maps_embed' => ['nullable', 'string'],
            'socials' => ['nullable', 'array'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'logo_position' => ['sometimes', 'required', Rule::in(array_keys(CompanyProfile::IMAGE_POSITIONS))],
            'logo_fit' => ['sometimes', 'required', Rule::in(['contain', 'cover'])],
            'hero_image' => ['nullable', 'image', 'max:8192'],
            'hero_position' => ['sometimes', 'required', Rule::in(array_keys(CompanyProfile::IMAGE_POSITIONS))],
            'hero_fit' => ['sometimes', 'required', Rule::in(['contain', 'cover'])],
            'about_image' => ['nullable', 'image', 'max:8192'],
            'about_position' => ['sometimes', 'required', Rule::in(array_keys(CompanyProfile::IMAGE_POSITIONS))],
            'about_fit' => ['sometimes', 'required', Rule::in(['contain', 'cover'])],
            'org_image' => ['nullable', 'image', 'max:8192'],
            'org_position' => ['sometimes', 'required', Rule::in(array_keys(CompanyProfile::IMAGE_POSITIONS))],
            'org_fit' => ['sometimes', 'required', Rule::in(['contain', 'cover'])],
        ]);

        $profile = CompanyProfile::current() ?? new CompanyProfile();
        $profile->fill(collect($data)->except(['logo', 'hero_image', 'about_image', 'org_image'])->toArray());
        $profile->socials = $request->input('socials', []);
        $profile->logo = Media::store($request->file('logo'), 'uploads/company', $profile->logo);
        $profile->hero_image = Media::store($request->file('hero_image'), 'uploads/company', $profile->hero_image);
        $profile->about_image = Media::store($request->file('about_image'), 'uploads/company', $profile->about_image);
        $profile->org_image = Media::store($request->file('org_image'), 'uploads/company', $profile->org_image);
        $profile->save();

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
