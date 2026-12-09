<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Services', [
            'services' => Service::with('items')->orderBy('sort')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $items = $this->items($request);
        unset($data['items']);

        $service = Service::create($data);
        $this->syncItems($service, $items);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validated($request);
        $items = $this->items($request);
        unset($data['items']);

        $service->update($data);
        $this->syncItems($service, $items);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'icon' => ['nullable', 'string', 'max:60'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'items' => ['nullable', 'array'],
            'items.*' => ['nullable', 'string', 'max:255'],
        ]);
    }

    protected function items(Request $request): array
    {
        return collect($request->input('items', []))
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->values()
            ->all();
    }

    protected function syncItems(Service $service, array $items): void
    {
        $service->items()->delete();

        foreach ($items as $index => $name) {
            $service->items()->create(['name' => $name, 'sort' => $index + 1]);
        }
    }
}
