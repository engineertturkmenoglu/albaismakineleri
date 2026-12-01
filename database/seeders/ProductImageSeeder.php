<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductImageSeeder extends Seeder
{
    /** Kök kategori adı => [koyu renk, açık renk] */
    protected array $palette = [
        'Hidrolik Sistem' => ['#1d4ed8', '#3b82f6'],
        'Motor Parçaları' => ['#b91c1c', '#ef4444'],
        'Yürüyüş Takımı' => ['#b45309', '#f59e0b'],
        'Filtreler' => ['#15803d', '#22c55e'],
        'Elektrik Sistemi' => ['#6d28d9', '#8b5cf6'],
        'Fren & Debriyaj' => ['#334155', '#64748b'],
        'Şanzıman & Aktarma' => ['#0f766e', '#14b8a6'],
        'Kabin & Kaporta' => ['#c2410c', '#f97316'],
    ];

    public function run(): void
    {
        $disk = Storage::disk('public');

        Product::with('category.parent')->get()->each(function (Product $product) use ($disk) {
            $root = $product->category->parent?->name ?? $product->category->name;
            [$dark, $light] = $this->palette[$root] ?? ['#334155', '#64748b'];

            $path = "seed/product-{$product->id}.svg";
            $disk->put($path, $this->svg($product, $dark, $light));

            $product->images()->delete();
            $product->images()->create(['path' => $path, 'is_primary' => true, 'sort_order' => 0]);
        });
    }

    protected function svg(Product $product, string $dark, string $light): string
    {
        $brand = e($product->brand?->name ?? 'ALBA');
        $name = e(mb_strimwidth($product->name, 0, 30, '…', 'UTF-8'));
        $sku = e($product->sku ?? '');
        $cog = 'M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 0 0-.986.57c-.166.115-.334.126-.45.083L6.3 6.007a1.875 1.875 0 0 0-2.282.819l-.922 1.597a1.875 1.875 0 0 0 .432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 0 0 0 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 0 0-.432 2.385l.922 1.597a1.875 1.875 0 0 0 2.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 0 0 2.28-.819l.923-1.597a1.875 1.875 0 0 0-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 0 0 0-1.139c-.016-.2.059-.352.153-.43l.84-.692a1.875 1.875 0 0 0 .433-2.385l-.922-1.597a1.875 1.875 0 0 0-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 0 0-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 0 0-1.85-1.567h-1.843ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z';

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$light}"/>
      <stop offset="1" stop-color="{$dark}"/>
    </linearGradient>
    <pattern id="dots" width="28" height="28" patternUnits="userSpaceOnUse">
      <circle cx="2" cy="2" r="2" fill="#ffffff" fill-opacity="0.10"/>
    </pattern>
  </defs>
  <rect width="800" height="800" fill="url(#g)"/>
  <rect width="800" height="800" fill="url(#dots)"/>
  <g transform="translate(400 330) scale(11)">
    <path d="{$cog}" fill="#ffffff" fill-opacity="0.16" transform="translate(-12 -12)"/>
  </g>
  <text x="48" y="70" font-family="Arial, sans-serif" font-size="30" font-weight="800" fill="#ffffff" fill-opacity="0.85">ALBA</text>
  <rect x="0" y="620" width="800" height="180" fill="#0f172a" fill-opacity="0.55"/>
  <text x="48" y="672" font-family="Arial, sans-serif" font-size="26" font-weight="700" fill="#ffffff" fill-opacity="0.75" letter-spacing="2">{$brand}</text>
  <text x="48" y="722" font-family="Arial, sans-serif" font-size="40" font-weight="800" fill="#ffffff">{$name}</text>
  <text x="48" y="762" font-family="Arial, sans-serif" font-size="22" fill="#ffffff" fill-opacity="0.7">{$sku}</text>
</svg>
SVG;
    }
}
