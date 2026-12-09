<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationMember;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrganizationMemberController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Organization', [
            'members' => OrganizationMember::orderBy('tier')->orderBy('sort')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo'] = Media::store($request->file('photo'), 'uploads/organization');

        OrganizationMember::create($data);

        return back()->with('success', 'Anggota struktur organisasi berhasil ditambahkan.');
    }

    public function update(Request $request, OrganizationMember $organization): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo'] = Media::store($request->file('photo'), 'uploads/organization', $organization->photo);

        $organization->update($data);

        return back()->with('success', 'Anggota struktur organisasi berhasil diperbarui.');
    }

    public function destroy(OrganizationMember $organization): RedirectResponse
    {
        Media::delete($organization->photo);
        $organization->delete();

        return back()->with('success', 'Anggota struktur organisasi berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'tier' => ['required', 'integer', 'in:1,2,3'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['boolean'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ]);

        if (array_key_exists('sort', $data) && $data['sort'] === null) {
            $data['sort'] = 0;
        }

        return $data;
    }
}
