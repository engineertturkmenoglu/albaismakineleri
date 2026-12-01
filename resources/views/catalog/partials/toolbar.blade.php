<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
    <p class="text-sm text-ink-500">
        <span class="font-semibold text-ink-800">{{ $products->total() }}</span> ürün bulundu
    </p>
    <form method="GET" class="flex items-center gap-2" x-data>
        @foreach(request()->except(['sort', 'page']) as $key => $val)
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
        @endforeach
        <label class="text-sm text-ink-500 hidden sm:block">Sırala:</label>
        <select name="sort" onchange="this.form.submit()"
                class="rounded-lg border-ink-300 text-sm py-2 pr-8 focus:border-primary-500 focus:ring-primary-500">
            <option value="newest" @selected(request('sort','newest')==='newest')>En Yeni</option>
            <option value="price_asc" @selected(request('sort')==='price_asc')>Fiyat: Artan</option>
            <option value="price_desc" @selected(request('sort')==='price_desc')>Fiyat: Azalan</option>
            <option value="name" @selected(request('sort')==='name')>İsim (A-Z)</option>
            <option value="popular" @selected(request('sort')==='popular')>En Popüler</option>
        </select>
    </form>
</div>

@if($products->isEmpty())
    <div class="rounded-xl border border-dashed border-ink-300 bg-white py-16 text-center">
        <svg class="w-14 h-14 mx-auto text-ink-300" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        <p class="mt-4 font-semibold text-ink-700">Ürün bulunamadı</p>
        <p class="text-sm text-ink-500 mt-1">Filtreleri değiştirmeyi veya farklı bir arama yapmayı deneyin.</p>
    </div>
@else
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
    <div class="mt-8">
        {{ $products->links() }}
    </div>
@endif
