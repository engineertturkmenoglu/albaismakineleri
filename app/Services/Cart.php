<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class Cart
{
    protected const KEY = 'cart';

    /** @return array<int, array> */
    public function items(): array
    {
        return Session::get(self::KEY, []);
    }

    public function add(Product $product, int $qty = 1): void
    {
        $items = $this->items();
        $id = $product->id;
        $current = $items[$id]['qty'] ?? 0;
        $qty = max(1, $current + $qty);

        if ($product->stock > 0) {
            $qty = min($qty, $product->stock);
        }

        $items[$id] = [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'price' => (float) $product->price,
            'qty' => $qty,
            'stock' => $product->stock,
            'image' => $product->primary_image,
        ];

        Session::put(self::KEY, $items);
    }

    public function update(int $productId, int $qty): void
    {
        $items = $this->items();
        if (! isset($items[$productId])) {
            return;
        }

        if ($qty <= 0) {
            $this->remove($productId);
            return;
        }

        $stock = $items[$productId]['stock'] ?? 0;
        if ($stock > 0) {
            $qty = min($qty, $stock);
        }

        $items[$productId]['qty'] = $qty;
        Session::put(self::KEY, $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->items();
        unset($items[$productId]);
        Session::put(self::KEY, $items);
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum(array_column($this->items(), 'qty'));
    }

    public function subtotal(): float
    {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item['price'] * $item['qty'];
        }
        return $total;
    }

    public function isEmpty(): bool
    {
        return count($this->items()) === 0;
    }

    /** Frontend (Alpine) için sepetin JSON özeti. */
    public function summary(): array
    {
        $items = [];
        foreach ($this->items() as $id => $item) {
            $lineTotal = $item['price'] * $item['qty'];
            $items[(string) $id] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'slug' => $item['slug'],
                'sku' => $item['sku'] ?? null,
                'price' => (float) $item['price'],
                'price_formatted' => $this->money($item['price']),
                'qty' => (int) $item['qty'],
                'stock' => (int) ($item['stock'] ?? 0),
                'image_url' => ! empty($item['image']) ? Storage::url($item['image']) : null,
                'line_total' => $lineTotal,
                'line_total_formatted' => $this->money($lineTotal),
                'url' => route('product.show', $item['slug']),
            ];
        }

        $subtotal = $this->subtotal();

        return [
            'count' => $this->count(),
            'subtotal' => $subtotal,
            'subtotal_formatted' => $this->money($subtotal),
            'items' => $items,
        ];
    }

    protected function money(float $value): string
    {
        return number_format($value, 2, ',', '.').' ₺';
    }
}
