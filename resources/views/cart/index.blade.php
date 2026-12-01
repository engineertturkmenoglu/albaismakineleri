@extends('layouts.storefront')

@section('title', 'Sepetim')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-ink-900 mb-6">Sepetim</h1>

    {{-- Boş sepet --}}
    <div x-show="$store.cart.isEmpty()" x-cloak class="rounded-2xl border border-dashed border-ink-300 bg-white py-20 text-center">
        <svg class="w-16 h-16 mx-auto text-ink-300" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
        <p class="mt-4 text-lg font-semibold text-ink-700">Sepetiniz boş</p>
        <p class="text-ink-500 mt-1">Hemen ürünleri keşfetmeye başlayın.</p>
        <a href="{{ route('search') }}" class="mt-6 inline-flex rounded-lg bg-primary-600 px-6 py-3 font-semibold text-white hover:bg-primary-700 transition">Alışverişe Başla</a>
    </div>

    {{-- Dolu sepet --}}
    <div x-show="!$store.cart.isEmpty()" x-cloak class="grid lg:grid-cols-[1fr_360px] gap-8">
        {{-- Ürünler --}}
        <div class="space-y-3">
            <template x-for="item in $store.cart.list()" :key="item.id">
                <div class="flex gap-4 rounded-xl border border-ink-200 bg-white p-4" :class="$store.cart.isLoading(item.id) && 'opacity-60'">
                    <a :href="item.url" class="shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-lg bg-ink-50 overflow-hidden grid place-items-center">
                        <img :src="item.image_url" x-show="item.image_url" class="w-full h-full object-cover" alt="">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a :href="item.url" class="font-semibold text-ink-800 hover:text-primary-600 line-clamp-2" x-text="item.name"></a>
                        <p class="text-xs text-ink-400 mt-0.5" x-show="item.sku" x-text="'Kod: ' + item.sku"></p>
                        <p class="text-sm text-ink-500 mt-1"><span x-text="item.price_formatted"></span> / adet</p>

                        <div class="mt-3 flex items-center justify-between gap-3">
                            <div class="flex items-center rounded-lg border border-ink-300 overflow-hidden">
                                <button @click="$store.cart.dec(item.id)" class="px-3 py-1.5 text-ink-600 hover:bg-ink-50 font-bold">−</button>
                                <span class="w-10 text-center text-sm font-semibold" x-text="item.qty"></span>
                                <button @click="$store.cart.inc(item.id)" class="px-3 py-1.5 text-ink-600 hover:bg-ink-50 font-bold">+</button>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="font-bold text-ink-900" x-text="item.line_total_formatted"></span>
                                <button @click="$store.cart.remove(item.id)" class="text-ink-400 hover:text-red-600" title="Kaldır">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <div class="flex justify-between pt-2">
                <a href="{{ route('search') }}" class="text-sm font-semibold text-primary-600 hover:underline">← Alışverişe devam et</a>
                <button @click="$store.cart.clear()" class="text-sm text-ink-500 hover:text-red-600">Sepeti boşalt</button>
            </div>
        </div>

        {{-- Özet --}}
        <div>
            <div class="rounded-2xl border border-ink-200 bg-white p-6 lg:sticky lg:top-40">
                <h2 class="font-bold text-ink-900 text-lg mb-4">Sipariş Özeti</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-ink-500">Ara Toplam</span><span class="font-medium" x-text="$store.cart.subtotal"></span></div>
                    <div class="flex justify-between"><span class="text-ink-500">KDV (%20)</span><span class="font-medium" x-text="$store.cart.tax"></span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Kargo</span><span class="font-medium text-green-600">Ücretsiz</span></div>
                </div>
                <div class="mt-4 pt-4 border-t border-ink-200 flex justify-between items-center">
                    <span class="font-bold text-ink-900">Genel Toplam</span>
                    <span class="text-2xl font-extrabold text-ink-900" x-text="$store.cart.total"></span>
                </div>

                <a href="{{ route('checkout.index') }}" class="mt-5 block text-center rounded-lg bg-primary-600 px-6 py-3.5 font-bold text-white hover:bg-primary-700 transition">
                    @auth Ödemeye Geç @else Giriş Yap & Sipariş Ver @endauth
                </a>
                @guest
                    <p class="mt-3 text-xs text-center text-ink-500">Sipariş verebilmek için üyelik gereklidir.</p>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
