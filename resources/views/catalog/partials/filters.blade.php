@php($brands = $brands ?? null)
<form method="GET" class="space-y-6">
    <input type="hidden" name="sort" value="{{ request('sort') }}">
    @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif

    @if(!empty($subcategories) && $subcategories->isNotEmpty())
        <div>
            <h3 class="font-semibold text-ink-900 mb-3">Alt Kategoriler</h3>
            <ul class="space-y-1.5">
                @foreach($subcategories as $sub)
                    <li>
                        <a href="{{ route('category.show', $sub) }}" class="flex items-center justify-between text-sm text-ink-600 hover:text-primary-600">
                            <span>{{ $sub->name }}</span>
                            <svg class="w-4 h-4 text-ink-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($brands && $brands->isNotEmpty())
        <div class="pt-2 border-t border-ink-100">
            <h3 class="font-semibold text-ink-900 mb-3">Marka</h3>
            <div class="space-y-2 max-h-56 overflow-y-auto pr-1">
                @foreach($brands as $b)
                    <label class="flex items-center gap-2 text-sm text-ink-600 cursor-pointer">
                        <input type="radio" name="brand" value="{{ $b->slug }}" @checked(request('brand')===$b->slug)
                               class="text-primary-600 focus:ring-primary-500">
                        {{ $b->name }}
                    </label>
                @endforeach
            </div>
        </div>
    @endif

    <div class="pt-2 border-t border-ink-100">
        <h3 class="font-semibold text-ink-900 mb-3">Fiyat Aralığı (₺)</h3>
        <div class="flex items-center gap-2">
            <input type="number" name="min" value="{{ request('min') }}" placeholder="Min" min="0"
                   class="w-full rounded-lg border-ink-300 text-sm py-2 focus:border-primary-500 focus:ring-primary-500">
            <span class="text-ink-400">-</span>
            <input type="number" name="max" value="{{ request('max') }}" placeholder="Max" min="0"
                   class="w-full rounded-lg border-ink-300 text-sm py-2 focus:border-primary-500 focus:ring-primary-500">
        </div>
    </div>

    <div class="pt-2 border-t border-ink-100">
        <h3 class="font-semibold text-ink-900 mb-3">Durum</h3>
        <div class="space-y-2">
            @foreach(\App\Models\Product::CONDITIONS as $key => $label)
                <label class="flex items-center gap-2 text-sm text-ink-600 cursor-pointer">
                    <input type="radio" name="condition" value="{{ $key }}" @checked(request('condition')===$key)
                           class="text-primary-600 focus:ring-primary-500">
                    {{ $label }}
                </label>
            @endforeach
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm font-medium text-ink-700 cursor-pointer pt-2 border-t border-ink-100">
        <input type="checkbox" name="stock" value="1" @checked(request('stock'))
               class="rounded text-primary-600 focus:ring-primary-500">
        Sadece stoktakiler
    </label>

    <div class="flex gap-2 pt-2">
        <button type="submit" class="flex-1 rounded-lg bg-primary-600 text-white text-sm font-semibold py-2.5 hover:bg-primary-700 transition">Filtrele</button>
        <a href="{{ url()->current() }}" class="grid place-items-center rounded-lg border border-ink-300 text-ink-600 text-sm font-semibold px-3 hover:bg-ink-50 transition">Temizle</a>
    </div>
</form>
