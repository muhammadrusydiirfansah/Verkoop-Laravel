<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProductController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:120'],
        ]);

        $search = trim($validated['search'] ?? '');
        $categorySlug = $validated['category'] ?? '';

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with('category')
            ->where('is_available', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when(
                $categorySlug !== '',
                fn ($query) => $query->whereHas(
                    'category',
                    fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug),
                ),
            )
            ->orderBy('id')
            ->paginate(24)
            ->withQueryString();

        return view('pages.products.index', compact('categories', 'products', 'search', 'categorySlug'));
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'partner']);

        abort_unless($product->is_available && $product->category->is_active, 404);

        $relatedProducts = Product::query()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->where('is_available', true)
            ->whereKeyNot($product->id)
            ->orderBy('id')
            ->limit(6)
            ->get();

        return view('pages.products.show', compact('product', 'relatedProducts'));
    }
}
