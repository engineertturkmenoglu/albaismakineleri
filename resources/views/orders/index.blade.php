@extends('layouts.storefront')

@section('title', 'Siparişlerim')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl md:text-3xl font-extrabold text-ink-900">Siparişlerim</h1>
        <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-primary-600 hover:underline">Hesap Ayarları</a>
    </div>

    @if($orders->isEmpty())
        <div class="rounded-2xl border border-dashed border-ink-300 bg-white py-16 text-center">
            <p class="text-lg font-semibold text-ink-700">Henüz siparişiniz yok</p>
            <a href="{{ route('search') }}" class="mt-5 inline-flex rounded-lg bg-primary-600 px-6 py-3 font-semibold text-white hover:bg-primary-700 transition">Alışverişe Başla</a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($orders as $order)
                @php($colors = ['pending'=>'bg-amber-100 text-amber-800','confirmed'=>'bg-blue-100 text-blue-800','processing'=>'bg-blue-100 text-blue-800','shipped'=>'bg-indigo-100 text-indigo-800','delivered'=>'bg-green-100 text-green-800','cancelled'=>'bg-red-100 text-red-800'])
                <a href="{{ route('orders.show', $order) }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-ink-200 bg-white p-5 hover:border-primary-300 hover:shadow-sm transition">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-ink-900">{{ $order->order_number }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $colors[$order->status] ?? 'bg-ink-100 text-ink-700' }}">{{ $order->status_label }}</span>
                        </div>
                        <p class="text-sm text-ink-500 mt-1">{{ $order->created_at->format('d.m.Y H:i') }} · {{ $order->items_count }} ürün</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-lg font-extrabold text-ink-900">{{ number_format($order->total, 2, ',', '.') }} ₺</span>
                        <svg class="w-5 h-5 text-ink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
