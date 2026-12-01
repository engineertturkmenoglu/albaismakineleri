<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected Cart $cart)
    {
    }

    public function index()
    {
        return view('cart.index', [
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        if ($product->stock <= 0) {
            return $this->respond($request, false, 'Bu ürün stokta bulunmuyor.', 422);
        }

        $qty = max(1, (int) $request->input('qty', 1));
        $this->cart->add($product, $qty);

        return $this->respond($request, true, $product->name.' sepete eklendi.');
    }

    public function update(Request $request, int $product)
    {
        $this->cart->update($product, (int) $request->input('qty', 1));

        return $this->respond($request, true, 'Sepet güncellendi.');
    }

    public function remove(Request $request, int $product)
    {
        $this->cart->remove($product);

        return $this->respond($request, true, 'Ürün sepetten çıkarıldı.');
    }

    public function clear(Request $request)
    {
        $this->cart->clear();

        return $this->respond($request, true, 'Sepet boşaltıldı.');
    }

    /** AJAX ise JSON özet, değilse geri yönlendirme. */
    protected function respond(Request $request, bool $ok, string $message, int $status = 200)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'ok' => $ok,
                'message' => $message,
                'cart' => $this->cart->summary(),
            ], $status);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
