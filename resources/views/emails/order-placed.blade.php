<x-mail::message>
# Siparişiniz Alındı 🎉

Merhaba **{{ $order->customer_name }}**,

**{{ $order->order_number }}** numaralı siparişiniz başarıyla oluşturuldu. Aşağıda sipariş özetinizi bulabilirsiniz.

<x-mail::table>
| Ürün | Adet | Tutar |
|:------|:----:|------:|
@foreach($order->items as $item)
| {{ $item->name }} | {{ $item->quantity }} | {{ number_format($item->subtotal, 2, ',', '.') }} ₺ |
@endforeach
</x-mail::table>

**Ara Toplam:** {{ number_format($order->subtotal, 2, ',', '.') }} ₺
**KDV (%20):** {{ number_format($order->tax, 2, ',', '.') }} ₺
**Kargo:** {{ $order->shipping > 0 ? number_format($order->shipping, 2, ',', '.').' ₺' : 'Ücretsiz' }}
**Genel Toplam:** **{{ number_format($order->total, 2, ',', '.') }} ₺**

**Ödeme Yöntemi:** {{ $order->payment_method_label }}

@if($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
<x-mail::panel>
**Havale / EFT Bilgileri** — Açıklama kısmına **{{ $order->order_number }}** yazmayı unutmayın.

@foreach(config('company.bank_accounts') as $acc)
**{{ $acc['bank'] }}** — {{ $acc['holder'] }}
`{{ $acc['iban'] }}`
@endforeach
</x-mail::panel>
@endif

<x-mail::button :url="route('orders.show', $order)">
Siparişimi Görüntüle
</x-mail::button>

**Teslimat Adresi:**
{{ $order->shipping_address }}, {{ $order->district }} {{ $order->city }}

Bizi tercih ettiğiniz için teşekkür ederiz.

Saygılarımızla,
**{{ config('company.name') }}**
</x-mail::message>
