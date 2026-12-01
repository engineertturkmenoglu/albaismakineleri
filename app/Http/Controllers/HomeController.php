<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->orderBy('sort_order')->get();

        $featured = Product::active()->with('images', 'brand')
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $newest = Product::active()->with('images', 'brand')
            ->latest()
            ->take(8)
            ->get();

        $rootCategories = Category::query()
            ->where('is_active', true)
            ->roots()
            ->with('children.children')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(12)
            ->get();

        // Alt kategoriler dahil aktif ürün sayısı
        $productCounts = Product::active()
            ->selectRaw('category_id, COUNT(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $rootCategories->each(function (Category $cat) use ($productCounts) {
            $cat->total_products = collect($cat->descendantIds())
                ->sum(fn ($id) => (int) ($productCounts[$id] ?? 0));
        });

        $brands = Brand::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(12)
            ->get();

        return view('home', compact('banners', 'featured', 'newest', 'rootCategories', 'brands'));
    }
}
