<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->query('q');

        return Inertia::render('Admin/Products', [
            'products' => Product::query()
                ->when($search, fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
                ->orderBy('sort')
                ->orderBy('name')
                ->get(),
            'filters' => ['q' => $search],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = Media::store($request->file('image'), 'uploads/products');
        $data['brochure'] = Media::store($request->file('brochure'), 'uploads/brochures');

        Product::create($data);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = Media::store($request->file('image'), 'uploads/products', $product->image);
        $data['brochure'] = Media::store($request->file('brochure'), 'uploads/brochures', $product->brochure);

        $product->update($data);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Media::delete($product->image);
        Media::delete($product->brochure);
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:30'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'brochure' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);
    }
}
