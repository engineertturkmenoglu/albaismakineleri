@extends('layouts.storefront')

@section('title', 'Sipariş '.$order->order_number)

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8">
    <x-breadcrumb :items="[['label' => 'Siparişlerim', 'url' => route('orders.index')], ['label' => $order->order_number]]" />

    @php($colors = ['pending'=>'bg-amber-100 text-amber-800','confirmed'=>'bg-blue-100 text-blue-800','processing'=>'bg-blue-100 text-blue-800','shipped'=>'bg-indigo-100 text-indigo-800','delivered'=>'bg-green-100 text-green-800','cancelled'=>'bg-red-100 text-red-800'])

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-ink-900">Sipariş {{ $order->order_number }}</h1>
            <p class="text-sm text-ink-500 mt-1">{{ $order->created_at->format('d F Y, H:i') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $colors[$order->status] ?? 'bg-ink-100 text-ink-700' }}">{{ $order->status_label }}</span>
            <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : ($order->payment_status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">{{ $order->payment_status_label }}</span>
        </div>
    </div>

    {{-- Havale/EFT ödeme talimatı --}}
    @if($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <div class="flex-1">
                    <h2 class="font-bold text-amber-900">Havale / EFT ile Ödeme</h2>
                    <p class="text-sm text-amber-800 mt-1">Lütfen <b>{{ number_format($order->total, 2, ',', '.') }} ₺</b> tutarı aşağıdaki hesaplardan birine, açıklamaya <b>{{ $order->order_number }}</b> yazarak gönderin. Ödemeniz onaylanınca siparişiniz hazırlanacaktır.</p>
                    <div class="mt-4 grid sm:grid-cols-2 gap-3">
                        @foreach(config('company.bank_accounts') as $acc)
                            <div class="rounded-lg bg-white border border-amber-200 p-4">
                                <div class="font-semibold text-ink-900">{{ $acc['bank'] }}</div>
                                <div class="text-xs text-ink-500 mt-0.5">{{ $acc['holder'] }}</div>
                                <div class="mt-2 font-mono text-sm text-ink-800 select-all">{{ $acc['iban'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="mt-6 grid md:grid-cols-2 gap-4">
        <div class="rounded-xl border border-ink-200 bg-white p-5">
            <h2 class="font-semibold text-ink-900 mb-3">Teslimat Bilgileri</h2>
            <dl class="text-sm space-y-1.5 text-ink-600">
                <div><dt class="inline text-ink-400">Ad Soyad:</dt> <dd class="inline font-medium text-ink-800">{{ $order->customer_name }}</dd></div>
                <div><dt class="inline text-ink-400">Telefon:</dt> <dd class="inline">{{ $order->customer_phone }}</dd></div>
                <div><dt class="inline text-ink-400">E-posta:</dt> <dd class="inline">{{ $order->customer_email }}</dd></div>
                <div><dt class="inline text-ink-400">Adres:</dt> <dd class="inline">{{ $order->shipping_address }}, {{ $order->district }} {{ $order->city }}</dd></div>
            </dl>
        </div>
        @if($order->company)
            <div class="rounded-xl border border-ink-200 bg-white p-5">
                <h2 class="font-semibold text-ink-900 mb-3">Fatura Bilgileri</h2>
                <dl class="text-sm space-y-1.5 text-ink-600">
                    <div><dt class="inline text-ink-400">Firma:</dt> <dd class="inline font-medium text-ink-800">{{ $order->company }}</dd></div>
                    <div><dt class="inline text-ink-400">Vergi Dairesi:</dt> <dd class="inline">{{ $order->tax_office }}</dd></div>
                    <div><dt class="inline text-ink-400">Vergi No:</dt> <dd class="inline">{{ $order->tax_number }}</dd></div>
                </dl>
            </div>
        @endif
    </div>

    <div class="mt-4 rounded-xl border border-ink-200 bg-white overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-ink-50 text-ink-600">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold">Ürün</th>
                    <th class="text-center px-4 py-3 font-semibold">Adet</th>
                    <th class="text-right px-4 py-3 font-semibold">Birim Fiyat</th>
                    <th class="text-right px-5 py-3 font-semibold">Tutar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="font-medium text-ink-800">{{ $item->name }}</div>
                            @if($item->sku)<div class="text-xs text-ink-400">Kod: {{ $item->sku }}</div>@endif
                        </td>
                        <td class="text-center px-4 py-3">{{ $item->quantity }}</td>
                        <td class="text-right px-4 py-3">{{ number_format($item->price, 2, ',', '.') }} ₺</td>
                        <td class="text-right px-5 py-3 font-semibold">{{ number_format($item->subtotal, 2, ',', '.') }} ₺</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="border-t border-ink-200 p-5">
            <div class="ml-auto max-w-xs space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-ink-500">Ara Toplam</span><span class="font-medium">{{ number_format($order->subtotal, 2, ',', '.') }} ₺</span></div>
                <div class="flex justify-between"><span class="text-ink-500">KDV</span><span class="font-medium">{{ number_format($order->tax, 2, ',', '.') }} ₺</span></div>
                <div class="flex justify-between"><span class="text-ink-500">Kargo</span><span class="font-medium">{{ $order->shipping > 0 ? number_format($order->shipping, 2, ',', '.').' ₺' : 'Ücretsiz' }}</span></div>
                <div class="flex justify-between pt-2 border-t border-ink-200"><span class="font-bold text-ink-900">Toplam</span><span class="text-lg font-extrabold text-ink-900">{{ number_format($order->total, 2, ',', '.') }} ₺</span></div>
            </div>
        </div>
    </div>

    @if($order->note)
        <div class="mt-4 rounded-xl border border-ink-200 bg-white p-5">
            <h2 class="font-semibold text-ink-900 mb-1">Sipariş Notu</h2>
            <p class="text-sm text-ink-600">{{ $order->note }}</p>
        </div>
    @endif
</div>
@endsection
