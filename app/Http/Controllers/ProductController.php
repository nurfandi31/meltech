<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->query('q');

        $products = Product::query()
            ->active()
            ->when($search, fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('brand', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            }))
            ->orderBy('sort')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Products', [
            'products' => $products,
            'filters' => ['q' => $search],
        ]);
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);

        return Inertia::render('ProductShow', [
            'product' => $product,
            'related' => Product::active()
                ->whereKeyNot($product->id)
                ->orderBy('sort')
                ->take(3)
                ->get(),
        ]);
    }
}
