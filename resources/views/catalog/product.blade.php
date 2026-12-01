@extends('layouts.storefront')

@section('title', $product->name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->short_description ?? $product->description), 155))

@section('content')
@php
    $images = $product->images->pluck('path')->filter()->values();
@endphp
<div class="mx-auto max-w-7xl px-4 py-6">
    <x-breadcrumb :items="collect($product->category->ancestors())->push($product->category)->map(fn($c) => ['label' => $c->name, 'url' => route('category.show', $c)])->push(['label' => $product->name])->all()" />

    <div class="mt-6 grid lg:grid-cols-2 gap-8 lg:gap-12">
        {{-- Galeri --}}
        <div x-data="{ active: '{{ $images->first() ? \Illuminate\Support\Facades\Storage::url($images->first()) : '' }}' }">
            <div class="aspect-square rounded-2xl border border-ink-200 bg-white overflow-hidden grid place-items-center">
                @if($images->isNotEmpty())
                    <img :src="active" alt="{{ $product->name }}" class="w-full h-full object-contain">
                @else
                    <svg class="w-24 h-24 text-ink-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z"/></svg>
                @endif
            </div>
            @if($images->count() > 1)
                <div class="mt-3 grid grid-cols-5 gap-2">
                    @foreach($images as $img)
                        @php($url = \Illuminate\Support\Facades\Storage::url($img))
                        <button @click="active = '{{ $url }}'" :class="active === '{{ $url }}' ? 'border-primary-500' : 'border-ink-200'"
                                class="aspect-square rounded-lg border-2 bg-white overflow-hidden">
                            <img src="{{ $url }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Bilgiler --}}
        <div>
            @if($product->brand)
                <a href="{{ route('brand.show', $product->brand) }}" class="text-sm font-semibold uppercase tracking-wide text-primary-600 hover:underline">{{ $product->brand->name }}</a>
            @endif
            <h1 class="mt-1 text-2xl md:text-3xl font-extrabold text-ink-900">{{ $product->name }}</h1>

            <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                <span class="inline-flex items-center gap-1.5 rounded-md bg-ink-100 px-2.5 py-1 font-medium text-ink-700">{{ $product->condition_label }}</span>
                @if($product->sku)<span class="text-ink-500">Stok Kodu: <b class="text-ink-700">{{ $product->sku }}</b></span>@endif
                @if($product->oem_number)<span class="text-ink-500">OEM: <b class="text-ink-700">{{ $product->oem_number }}</b></span>@endif
            </div>

            {{-- Fiyat --}}
            <div class="mt-6 rounded-2xl border border-ink-200 bg-white p-5">
                @if($shoppingEnabled)
                    <div class="flex items-end gap-3">
                        @if($product->compare_at_price && $product->compare_at_price > $product->price)
                            <span class="text-lg text-ink-400 line-through">{{ number_format($product->compare_at_price, 2, ',', '.') }} ₺</span>
                        @endif
                    </div>
                    <div class="mt-1 text-3xl font-extrabold text-ink-900">{{ number_format($product->price, 2, ',', '.') }} ₺</div>
                    <p class="text-xs text-ink-400 mt-1">Fiyata KDV dahil değildir.</p>

                    <div class="mt-4 flex items-center gap-2 text-sm">
                        @if($product->in_stock)
                            <span class="inline-flex items-center gap-1.5 font-semibold text-green-700">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span> Stokta ({{ $product->stock }} {{ $product->unit }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 font-semibold text-red-600">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span> Stokta Yok
                            </span>
                        @endif
                    </div>
                @else
                    <div class="flex items-center gap-2 text-lg font-bold text-ink-900">
                        <svg class="w-6 h-6 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2Z"/></svg>
                        Fiyat için teklif alın
                    </div>
                    <p class="text-sm text-ink-500 mt-1">Güncel fiyat ve stok bilgisi için WhatsApp'tan bize ulaşın.</p>
                @endif

                @if($shoppingEnabled)
                    @if($product->in_stock)
                        <div class="mt-5 flex flex-col sm:flex-row gap-3" x-data="{ qty: 1 }">
                            <div class="flex items-center rounded-lg border border-ink-300 overflow-hidden w-fit">
                                <button type="button" @click="qty = Math.max(1, qty-1)" class="px-3.5 py-3 text-ink-600 hover:bg-ink-50">−</button>
                                <input type="number" x-model.number="qty" min="1" max="{{ max(1, $product->stock) }}" class="w-14 text-center border-0 focus:ring-0 py-3 font-semibold">
                                <button type="button" @click="qty = Math.min({{ max(1, $product->stock) }}, qty+1)" class="px-3.5 py-3 text-ink-600 hover:bg-ink-50">+</button>
                            </div>
                            <button type="button"
                                @click="$store.cart.burst($event); $store.cart.add({{ $product->id }}, qty)"
                                :disabled="$store.cart.isLoading({{ $product->id }})"
                                class="flex-1 inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-6 py-3 font-bold text-white hover:bg-primary-700 transition disabled:opacity-60">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                                Sepete Ekle
                            </button>
                        </div>

                        {{-- Sepette canlı gösterge --}}
                        <div x-show="$store.cart.inCart({{ $product->id }})" x-cloak class="mt-3 flex items-center justify-between gap-3 rounded-lg bg-primary-50 border border-primary-200 px-4 py-2.5">
                            <span class="text-sm font-medium text-primary-800">
                                <svg class="w-4 h-4 inline -mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                Sepetinizde <b x-text="$store.cart.qty({{ $product->id }})"></b> adet var
                            </span>
                            <button @click="$store.cart.open()" class="text-sm font-semibold text-primary-700 hover:underline">Sepeti Gör</button>
                        </div>
                    @else
                        <div class="mt-5">
                            <button disabled class="w-full rounded-lg bg-ink-100 py-3 font-bold text-ink-400 cursor-not-allowed">Stokta Yok</button>
                        </div>
                    @endif
                    @guest
                        <p class="mt-3 text-xs text-ink-500">Sipariş vermek için <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:underline">giriş yapın</a> veya <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:underline">üye olun</a>.</p>
                    @endguest
                @else
                    {{-- Alışveriş kapalı: Teklif Al (WhatsApp) --}}
                    @php($wa = \App\Support\Site::whatsappUrl($product))
                    <a href="{{ $wa ?? '#' }}" @if($wa) target="_blank" rel="noopener" @endif
                       class="mt-5 w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#25D366] px-6 py-4 font-bold text-white hover:bg-[#1ebe5b] transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.29.173-1.414-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        WhatsApp'tan Teklif Al
                    </a>
                @endif
            </div>

            @if($product->short_description)
                <p class="mt-6 text-ink-600 leading-relaxed">{{ $product->short_description }}</p>
            @endif
        </div>
    </div>

    {{-- Detay sekmeleri --}}
    <div class="mt-12" x-data="{ tab: 'desc' }">
        <div class="flex gap-1 border-b border-ink-200">
            <button @click="tab='desc'" :class="tab==='desc' ? 'border-primary-600 text-primary-600' : 'border-transparent text-ink-500'" class="px-4 py-3 font-semibold border-b-2 -mb-px">Ürün Açıklaması</button>
            @if($product->compatibilities->isNotEmpty())
                <button @click="tab='compat'" :class="tab==='compat' ? 'border-primary-600 text-primary-600' : 'border-transparent text-ink-500'" class="px-4 py-3 font-semibold border-b-2 -mb-px">Uyumlu Makineler</button>
            @endif
        </div>

        <div x-show="tab==='desc'" class="py-6 prose max-w-none text-ink-700">
            @if($product->description)
                {!! $product->description !!}
            @else
                <p class="text-ink-500">Bu ürün için detaylı açıklama girilmemiş.</p>
            @endif
        </div>

        @if($product->compatibilities->isNotEmpty())
            <div x-show="tab==='compat'" x-cloak class="py-6">
                <div class="overflow-x-auto rounded-xl border border-ink-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-ink-50 text-ink-600">
                            <tr>
                                <th class="text-left px-4 py-3 font-semibold">Makine Markası</th>
                                <th class="text-left px-4 py-3 font-semibold">Model</th>
                                <th class="text-left px-4 py-3 font-semibold">Not</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-100">
                            @foreach($product->compatibilities as $c)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-ink-800">{{ $c->machine_brand }}</td>
                                    <td class="px-4 py-3 text-ink-700">{{ $c->machine_model }}</td>
                                    <td class="px-4 py-3 text-ink-500">{{ $c->note ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- İlgili ürünler --}}
    @if($related->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-extrabold text-ink-900 mb-5">Benzer Ürünler</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($related as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
