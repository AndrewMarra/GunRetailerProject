<?php

namespace App\Modules\Catalog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Manufacturer;
use App\Modules\Catalog\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    /**
     * Storefront browse: search + faceted filters + per-column sort, paginated.
     * All filtering is expressed through Product's query scopes.
     */
    public function index(Request $request): Response
    {
        $products = Product::query()
            ->active()
            ->with(['manufacturer:id,name', 'category:id,name'])
            ->search($request->input('search'))
            ->ofType($request->input('types', []))
            ->byManufacturer($request->input('manufacturers', []))
            ->priceBetween($request->input('min'), $request->input('max'))
            ->inStockOnly($request->boolean('in_stock'))
            ->sortedBy($request->input('sort'), $request->input('direction'))
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Catalog/Index', [
            'products' => $products,
            // Echo current filter state back so the Vue controls stay in sync after reloads.
            'filters' => [
                'search' => $request->input('search', ''),
                'types' => array_values((array) $request->input('types', [])),
                'manufacturers' => array_map('intval', (array) $request->input('manufacturers', [])),
                'min' => $request->input('min'),
                'max' => $request->input('max'),
                'in_stock' => $request->boolean('in_stock'),
                'sort' => $request->input('sort', 'created_at'),
                'direction' => $request->input('direction', 'desc'),
            ],
            'facets' => [
                'types' => Product::TYPES,
                'manufacturers' => Manufacturer::orderBy('name')->get(['id', 'name']),
                'priceBounds' => [
                    'min' => (float) Product::active()->min('price'),
                    'max' => (float) Product::active()->max('price'),
                ],
            ],
        ]);
    }

    /** Product detail page, resolved by slug. */
    public function show(Product $product): Response
    {
        $this->authorize('view', $product);

        $product->load(['manufacturer', 'category']);

        return Inertia::render('Catalog/Show', [
            'product' => $product,
            'related' => Product::active()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->getKey())
                ->with('manufacturer:id,name')
                ->inRandomOrder()
                ->limit(4)
                ->get(),
        ]);
    }
}
