<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    /** Canlı arama önerileri (autocomplete). */
    public function suggest(Request $request)
    {
        $term = trim((string) $request->get('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json(['results' => []]);
        }

        $products = Product::active()
            ->with('images', 'brand')
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('oem_number', 'like', "%{$term}%");
            })
            ->orderByDesc('is_featured')
            ->limit(7)
            ->get();

        $shopping = Site::shoppingEnabled();

        return response()->json([
            'results' => $products->map(fn (Product $p) => [
                'name' => $p->name,
                'sku' => $p->sku,
                'brand' => $p->brand?->name,
                'url' => route('product.show', $p),
                'image_url' => $p->primary_image ? Storage::url($p->primary_image) : null,
                'price' => $shopping ? number_format((float) $p->price, 2, ',', '.').' ₺' : null,
            ])->all(),
        ]);
    }

    public function category(Request $request, Category $category)
    {
        abort_unless($category->is_active, 404);

        $category->load('children');
        $categoryIds = $category->descendantIds();

        $query = Product::active()
            ->with('images', 'brand')
            ->whereIn('category_id', $categoryIds);

        $this->applyFilters($query, $request);

        $products = $this->sortAndPaginate($query, $request);

        $brands = Brand::whereHas('products', fn ($q) => $q->whereIn('category_id', $categoryIds)->where('is_active', true))
            ->orderBy('name')
            ->get();

        return view('catalog.category', [
            'category' => $category,
            'products' => $products,
            'brands' => $brands,
            'title' => $category->name,
        ]);
    }

    public function brand(Request $request, Brand $brand)
    {
        abort_unless($brand->is_active, 404);

        $query = Product::active()
            ->with('images', 'brand')
            ->where('brand_id', $brand->id);

        $this->applyFilters($query, $request);

        $products = $this->sortAndPaginate($query, $request);

        return view('catalog.brand', [
            'brand' => $brand,
            'products' => $products,
            'title' => $brand->name.' Yedek Parçaları',
        ]);
    }

    public function product(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load('images', 'brand', 'category', 'compatibilities');
        $product->increment('views');

        $related = Product::active()
            ->with('images', 'brand')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('catalog.product', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->get('q', ''));

        $query = Product::active()->with('images', 'brand');

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%")
                    ->orWhere('oem_number', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%");
            });
        }

        $this->applyFilters($query, $request);
        $products = $this->sortAndPaginate($query, $request);

        return view('catalog.search', [
            'products' => $products,
            'term' => $term,
            'title' => $term !== '' ? "\"{$term}\" için sonuçlar" : 'Tüm Ürünler',
        ]);
    }

    protected function applyFilters($query, Request $request): void
    {
        if ($request->filled('brand')) {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $request->get('brand')));
        }

        if ($request->filled('min')) {
            $query->where('price', '>=', (float) $request->get('min'));
        }

        if ($request->filled('max')) {
            $query->where('price', '<=', (float) $request->get('max'));
        }

        if ($request->boolean('stock')) {
            $query->where('stock', '>', 0);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->get('condition'));
        }
    }

    protected function sortAndPaginate($query, Request $request)
    {
        match ($request->get('sort')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            'popular' => $query->orderByDesc('views'),
            default => $query->latest(),
        };

        return $query->paginate(12)->withQueryString();
    }
}
