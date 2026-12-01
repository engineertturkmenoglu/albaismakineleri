<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use App\Models\Order;
use App\Models\Product;
use App\Services\Cart;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public const TAX_RATE = 0.20; // %20 KDV

    public function __construct(
        protected Cart $cart,
        protected PaymentService $payments,
    ) {
    }

    public function index()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş.');
        }

        $subtotal = $this->cart->subtotal();
        $tax = round($subtotal * self::TAX_RATE, 2);

        return view('checkout.index', [
            'items' => $this->cart->items(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => 0,
            'total' => $subtotal + $tax,
            'user' => auth()->user(),
            'paymentMethods' => $this->payments->availableMethods(),
        ]);
    }

    public function store(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:255'],
            'tax_office' => ['nullable', 'string', 'max:255'],
            'tax_number' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(array_keys($this->payments->availableMethods()))],
        ], [], [
            'customer_name' => 'ad soyad',
            'customer_email' => 'e-posta',
            'customer_phone' => 'telefon',
            'shipping_address' => 'adres',
            'city' => 'il',
        ]);

        $subtotal = $this->cart->subtotal();
        $tax = round($subtotal * self::TAX_RATE, 2);
        $total = $subtotal + $tax;

        $order = DB::transaction(function () use ($data, $subtotal, $tax, $total, $request) {
            $order = Order::create([
                'order_number' => Order::generateNumber(),
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => 0,
                'total' => $total,
                ...$data,
            ]);

            foreach ($this->cart->items() as $item) {
                $order->items()->create([
                    'product_id' => $item['id'],
                    'name' => $item['name'],
                    'sku' => $item['sku'] ?? null,
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                Product::where('id', $item['id'])->where('stock', '>=', $item['qty'])
                    ->decrement('stock', $item['qty']);
            }

            return $order;
        });

        $this->cart->clear();

        // Sipariş bildirimi e-postaları (hata olursa sipariş akışını bozmasın)
        try {
            Mail::send(new OrderPlaced($order));
        } catch (\Throwable $e) {
            report($e);
        }

        // Kredi kartı ise ödeme sayfasına yönlendir
        if ($order->payment_method === 'credit_card') {
            return redirect()->route('payment.start', $order);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Siparişiniz alındı! Sipariş No: '.$order->order_number);
    }
}
