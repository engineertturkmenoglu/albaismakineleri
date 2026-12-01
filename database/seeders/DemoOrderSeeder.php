<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        // Ek demo müşteriler
        $customers = collect([
            ['Ahmet Yılmaz', 'musteri@alba.test', 'Yılmaz İnşaat Ltd.', '0555 111 22 33', 'İstanbul', 'Ümraniye'],
            ['Mehmet Demir', 'mehmet@ornek.test', 'Demir Hafriyat A.Ş.', '0532 444 55 66', 'Ankara', 'Sincan'],
            ['Kadir Çelik', 'kadir@ornek.test', 'Çelik Madencilik', '0542 777 88 99', 'İzmir', 'Kemalpaşa'],
            ['Hasan Kaya', 'hasan@ornek.test', 'Kaya Yapı Ltd.', '0505 222 33 44', 'Bursa', 'Nilüfer'],
        ])->map(fn ($c) => User::updateOrCreate(['email' => $c[1]], [
            'name' => $c[0],
            'password' => Hash::make('sifre1234'),
            'company' => $c[2],
            'phone' => $c[3],
            'is_admin' => false,
        ]))->all();

        $addresses = [
            ['İstanbul', 'Ümraniye', 'Atatürk Mah. Sanayi Cad. No:12'],
            ['Ankara', 'Sincan', 'Organize Sanayi Bölgesi 3. Cad. No:45'],
            ['İzmir', 'Kemalpaşa', 'Ulucak Mah. Fabrikalar Sok. No:7'],
            ['Bursa', 'Nilüfer', 'Minareliçavuş Mah. Üretim Cad. No:22'],
            ['Kocaeli', 'Gebze', 'Güzeller OSB 1200. Sok. No:9'],
        ];

        // Durum + ödeme kombinasyonları (sunum için çeşitlilik)
        $flows = [
            ['delivered', 'credit_card', 'paid'],
            ['delivered', 'bank_transfer', 'paid'],
            ['shipped', 'bank_transfer', 'paid'],
            ['processing', 'credit_card', 'paid'],
            ['confirmed', 'bank_transfer', 'paid'],
            ['pending', 'bank_transfer', 'pending'],
            ['pending', 'bank_transfer', 'pending'],
            ['cancelled', 'credit_card', 'failed'],
        ];

        $products = Product::where('is_active', true)->get();
        if ($products->isEmpty()) {
            return;
        }

        $orderCount = 20;
        for ($i = 0; $i < $orderCount; $i++) {
            $user = $customers[array_rand($customers)];
            [$status, $method, $payStatus] = $flows[$i % count($flows)];
            [$city, $district, $address] = $addresses[array_rand($addresses)];
            $createdAt = now()->subDays(rand(0, 75))->subHours(rand(0, 23));

            $lineItems = $products->random(rand(1, 4));
            $subtotal = 0;
            $items = [];
            foreach ($lineItems as $p) {
                $qty = rand(1, 3);
                $line = (float) $p->price * $qty;
                $subtotal += $line;
                $items[] = [
                    'product_id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'price' => $p->price,
                    'quantity' => $qty,
                    'subtotal' => $line,
                ];
            }
            $tax = round($subtotal * 0.20, 2);
            $total = $subtotal + $tax;

            $order = Order::create([
                'order_number' => 'ALB-'.$createdAt->format('Ymd').'-'.strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'status' => $status,
                'payment_method' => $method,
                'payment_status' => $payStatus,
                'payment_reference' => $payStatus === 'paid' && $method === 'credit_card' ? 'IYZ'.rand(100000, 999999) : null,
                'paid_at' => $payStatus === 'paid' ? $createdAt->copy()->addMinutes(rand(5, 120)) : null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => 0,
                'total' => $total,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
                'company' => $user->company,
                'tax_office' => $i % 3 === 0 ? $city.' VD' : null,
                'tax_number' => $i % 3 === 0 ? (string) rand(1000000000, 9999999999) : null,
                'shipping_address' => $address,
                'city' => $city,
                'district' => $district,
                'note' => $i % 4 === 0 ? 'Lütfen kargo öncesi arayınız.' : null,
            ]);

            $order->items()->createMany($items);

            // Geçmiş tarih ata (sunumda çeşitlilik)
            $order->timestamps = false;
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();
        }
    }
}
