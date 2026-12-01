<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PaymentService
{
    /** Aktif ödeme yöntemleri: anahtar => etiket */
    public function availableMethods(): array
    {
        $methods = ['bank_transfer' => Order::PAYMENT_METHODS['bank_transfer']];

        if ($this->cardEnabled()) {
            $methods['credit_card'] = Order::PAYMENT_METHODS['credit_card'];
        }

        return $methods;
    }

    public function cardEnabled(): bool
    {
        return (bool) config('services.iyzico.enabled');
    }

    /**
     * iyzico Checkout Form başlatır ve ödeme sayfası URL'sini döndürür.
     * Anahtarlar girildiğinde çalışır.
     */
    public function initializeIyzico(Order $order): string
    {
        if (! $this->cardEnabled()) {
            throw new RuntimeException('Kredi kartı ödemesi yapılandırılmamış.');
        }

        $uriPath = '/payment/iyzipos/checkoutform/initialize/auth/ecom';
        $body = $this->iyzicoRequestBody($order);
        $json = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $response = Http::withHeaders([
            'Authorization' => $this->iyzicoAuthHeader($uriPath, $json),
            'Content-Type' => 'application/json',
        ])->withBody($json, 'application/json')
            ->post(rtrim(config('services.iyzico.base_url'), '/').$uriPath);

        $data = $response->json();

        if (($data['status'] ?? null) !== 'success') {
            throw new RuntimeException($data['errorMessage'] ?? 'iyzico ödeme başlatılamadı.');
        }

        $order->update(['payment_reference' => $data['token'] ?? null]);

        return $data['paymentPageUrl'];
    }

    /** iyzico callback token'ı ile ödemeyi doğrular. */
    public function verifyIyzico(string $token): array
    {
        $uriPath = '/payment/iyzipos/checkoutform/auth/ecom/detail';
        $body = ['locale' => 'tr', 'token' => $token];
        $json = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $response = Http::withHeaders([
            'Authorization' => $this->iyzicoAuthHeader($uriPath, $json),
            'Content-Type' => 'application/json',
        ])->withBody($json, 'application/json')
            ->post(rtrim(config('services.iyzico.base_url'), '/').$uriPath);

        return $response->json() ?? [];
    }

    protected function iyzicoAuthHeader(string $uriPath, string $body): string
    {
        $apiKey = config('services.iyzico.api_key');
        $secret = config('services.iyzico.secret_key');
        $randomKey = now()->timestamp.Str::random(16);

        $signature = hash_hmac('sha256', $randomKey.$uriPath.$body, $secret);
        $params = "apiKey:{$apiKey}&randomKey:{$randomKey}&signature:{$signature}";

        return 'IYZWSv2 '.base64_encode($params);
    }

    protected function iyzicoRequestBody(Order $order): array
    {
        $nameParts = explode(' ', trim($order->customer_name), 2);

        return [
            'locale' => 'tr',
            'conversationId' => (string) $order->id,
            'price' => number_format((float) $order->subtotal, 2, '.', ''),
            'paidPrice' => number_format((float) $order->total, 2, '.', ''),
            'currency' => 'TRY',
            'basketId' => $order->order_number,
            'paymentGroup' => 'PRODUCT',
            'callbackUrl' => route('payment.callback', $order),
            'buyer' => [
                'id' => (string) $order->user_id,
                'name' => $nameParts[0] ?? $order->customer_name,
                'surname' => $nameParts[1] ?? '-',
                'gsmNumber' => $order->customer_phone,
                'email' => $order->customer_email,
                'identityNumber' => '11111111111',
                'registrationAddress' => $order->shipping_address,
                'city' => $order->city,
                'country' => 'Turkey',
            ],
            'shippingAddress' => [
                'contactName' => $order->customer_name,
                'city' => $order->city,
                'country' => 'Turkey',
                'address' => $order->shipping_address,
            ],
            'billingAddress' => [
                'contactName' => $order->company ?: $order->customer_name,
                'city' => $order->city,
                'country' => 'Turkey',
                'address' => $order->shipping_address,
            ],
            'basketItems' => $order->items->map(fn ($item) => [
                'id' => (string) $item->id,
                'name' => Str::limit($item->name, 60),
                'category1' => 'Yedek Parça',
                'itemType' => 'PHYSICAL',
                'price' => number_format((float) $item->subtotal, 2, '.', ''),
            ])->all(),
        ];
    }
}
