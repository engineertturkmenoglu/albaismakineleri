<div x-show="open" x-cloak x-transition.opacity
     class="absolute left-0 right-0 top-full mt-2 bg-white border border-ink-200 rounded-xl shadow-xl z-50 overflow-hidden text-left">
    <div x-show="loading" class="px-4 py-3 text-sm text-ink-400">Aranıyor…</div>

    <template x-for="r in results" :key="r.url">
        <a :href="r.url" class="flex items-center gap-3 px-4 py-2.5 hover:bg-primary-50 border-b border-ink-50 last:border-0">
            <span class="w-10 h-10 rounded-md bg-ink-50 overflow-hidden grid place-items-center shrink-0">
                <img :src="r.image_url" x-show="r.image_url" class="w-full h-full object-cover" alt="">
            </span>
            <span class="min-w-0 flex-1">
                <span class="block text-sm font-medium text-ink-800 truncate" x-text="r.name"></span>
                <span class="block text-xs text-ink-400 truncate">
                    <span x-show="r.brand" x-text="r.brand"></span><span x-show="r.brand && r.sku"> · </span><span x-show="r.sku" x-text="r.sku"></span>
                </span>
            </span>
            <span x-show="r.price" class="text-sm font-bold text-ink-900 shrink-0" x-text="r.price"></span>
        </a>
    </template>

    <div x-show="searched && !loading && results.length === 0" class="px-4 py-5 text-sm text-ink-500 text-center">
        Sonuç bulunamadı.
    </div>

    <button type="submit" x-show="results.length" class="block w-full text-center px-4 py-2.5 text-sm font-semibold text-primary-600 hover:bg-ink-50 border-t border-ink-100">
        Tüm sonuçları gör →
    </button>
</div>
