<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->query('q');

        return Inertia::render('Admin/Portfolios', [
            'portfolios' => Portfolio::query()
                ->with('category')
                ->when($search, fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
                ->orderBy('sort')
                ->get(),
            'categories' => Category::orderBy('sort')->get(),
            'filters' => ['q' => $search],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = Media::store($request->file('image'), 'uploads/portfolio');

        Portfolio::create($data);

        return back()->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = Media::store($request->file('image'), 'uploads/portfolio', $portfolio->image);

        $portfolio->update($data);

        return back()->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        Media::delete($portfolio->image);
        $portfolio->delete();

        return back()->with('success', 'Portofolio berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'client' => ['nullable', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'completed_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['boolean'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
