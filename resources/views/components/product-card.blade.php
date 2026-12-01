@props(['product'])
@php($shoppingEnabled = $shoppingEnabled ?? \App\Support\Site::shoppingEnabled())

<div class="group flex flex-col bg-white rounded-xl border border-ink-200 overflow-hidden hover:shadow-lg hover:border-primary-300 transition">
    <a href="{{ route('product.show', $product) }}" class="relative block aspect-square bg-ink-50 overflow-hidden">
        @if($product->primary_image)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($product->primary_image) }}" alt="{{ $product->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
        @else
            <div class="w-full h-full grid place-items-center text-ink-300">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z"/></svg>
            </div>
        @endif

        <div class="absolute top-2 left-2 flex flex-col gap-1">
            @if($shoppingEnabled && !$product->in_stock)
                <span class="rounded-md bg-ink-700 text-white text-xs font-semibold px-2 py-1">Stok Yok</span>
            @endif
        </div>
    </a>

    <div class="flex flex-col flex-1 p-3.5">
        @if($product->brand)
            <span class="text-[11px] font-semibold uppercase tracking-wide text-primary-600">{{ $product->brand->name }}</span>
        @endif
        <a href="{{ route('product.show', $product) }}" class="mt-1 text-sm font-medium text-ink-800 line-clamp-2 hover:text-primary-600 min-h-[2.5rem]">
            {{ $product->name }}
        </a>
        @if($product->sku)
            <span class="mt-1 text-xs text-ink-400">Kod: {{ $product->sku }}</span>
        @endif

        <div class="mt-auto pt-3">
            @if($shoppingEnabled)
                <div class="mb-3">
                    @if($product->compare_at_price && $product->compare_at_price > $product->price)
                        <span class="block text-xs text-ink-400 line-through">{{ number_format($product->compare_at_price, 2, ',', '.') }} ₺</span>
                    @endif
                    <span class="block text-lg font-extrabold text-ink-900">{{ number_format($product->price, 2, ',', '.') }} ₺</span>
                </div>
            @else
                <div class="mb-3">
                    <span class="block text-sm font-semibold text-[#25D366]">Fiyat için teklif alın</span>
                </div>
            @endif

            @if($shoppingEnabled)
                @if($product->in_stock)
                    {{-- Sepette değilse: Ekle butonu --}}
                    <button x-show="!$store.cart.inCart({{ $product->id }})"
                            @click="$store.cart.burst($event); $store.cart.add({{ $product->id }})"
                            :disabled="$store.cart.isLoading({{ $product->id }})"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 py-2.5 text-sm font-semibold text-white hover:bg-primary-700 transition disabled:opacity-60">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                        Sepete Ekle
                    </button>

                    {{-- Sepetteyse: −/+ sayaç --}}
                    <div x-show="$store.cart.inCart({{ $product->id }})" x-cloak
                         class="flex items-center justify-between rounded-lg border-2 border-primary-500 overflow-hidden"
                         :class="$store.cart.isLoading({{ $product->id }}) && 'opacity-60 pointer-events-none'">
                        <button @click="$store.cart.dec({{ $product->id }})" class="px-4 py-2.5 text-primary-700 hover:bg-primary-50 font-bold text-lg leading-none">−</button>
                        <span class="flex flex-col items-center leading-none">
                            <span class="font-bold text-ink-900" x-text="$store.cart.qty({{ $product->id }})"></span>
                            <span class="text-[10px] text-primary-600 font-medium">sepette</span>
                        </span>
                        <button @click="$store.cart.inc({{ $product->id }})" class="px-4 py-2.5 text-primary-700 hover:bg-primary-50 font-bold text-lg leading-none">+</button>
                    </div>
                @else
                    <button disabled class="w-full rounded-lg bg-ink-100 py-2.5 text-sm font-semibold text-ink-400 cursor-not-allowed">Stokta Yok</button>
                @endif
            @else
                {{-- Alışveriş kapalı: Teklif Al (WhatsApp) --}}
                <a href="{{ \App\Support\Site::whatsappUrl($product) ?? route('product.show', $product) }}"
                   @if(\App\Support\Site::whatsappUrl($product)) target="_blank" rel="noopener" @endif
                   class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#25D366] py-2.5 text-sm font-semibold text-white hover:bg-[#1ebe5b] transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.29.173-1.414-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    Teklif Al
                </a>
            @endif
        </div>
    </div>
</div>
