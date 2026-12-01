<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $payments)
    {
    }

    /** Kredi kartı ödemesini başlatır, iyzico ödeme sayfasına yönlendirir. */
    public function start(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order);
        }

        try {
            $url = $this->payments->initializeIyzico($order->load('items'));

            return redirect()->away($url);
        } catch (Throwable $e) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Ödeme başlatılamadı: '.$e->getMessage().' Havale/EFT ile ödeyebilirsiniz.');
        }
    }

    /** iyzico ödeme sonucunu işler. */
    public function callback(Request $request, Order $order)
    {
        $token = $request->input('token');

        if ($token) {
            try {
                $result = $this->payments->verifyIyzico($token);

                if (($result['status'] ?? null) === 'success' && ($result['paymentStatus'] ?? null) === 'SUCCESS') {
                    $order->markAsPaid($result['paymentId'] ?? $token);

                    return redirect()->route('orders.show', $order)
                        ->with('success', 'Ödemeniz başarıyla alındı. Teşekkür ederiz!');
                }
            } catch (Throwable $e) {
                // aşağıdaki hata mesajına düşer
            }
        }

        $order->update(['payment_status' => 'failed']);

        return redirect()->route('orders.show', $order)
            ->with('error', 'Ödeme tamamlanamadı. Lütfen tekrar deneyin veya Havale/EFT kullanın.');
    }
}
