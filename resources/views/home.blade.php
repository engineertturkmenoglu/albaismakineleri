@extends('layouts.storefront')

@section('title', 'İş Makineleri Yedek Parça')

@section('content')
    {{-- Banner (tam ekran genişliği) --}}
    <section class="pt-4 md:pt-6">
        @if($banners->isNotEmpty())
                <div x-data="{
                        active: 0,
                        count: {{ $banners->count() }},
                        timer: null,
                        next() { this.active = (this.active + 1) % this.count },
                        prev() { this.active = (this.active - 1 + this.count) % this.count },
                        go(i) { this.active = i },
                        start() { if (this.count > 1) this.timer = setInterval(() => this.next(), 6000) },
                        stop() { clearInterval(this.timer) }
                     }"
                     x-init="start()" @mouseenter="stop()" @mouseleave="start()"
                     class="group relative h-[28rem] md:h-[40rem] overflow-hidden bg-ink-950 rounded-t-[1.75rem] md:rounded-t-[2.75rem]">

                @foreach($banners as $i => $banner)
                    <div x-show="active === {{ $i }}"
                         x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-700" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         @if(!$loop->first) x-cloak @endif
                         class="absolute inset-0">
                        {{-- Arka plan görsel (yavaş zoom) --}}
                        @if($banner->image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($banner->image) }}" alt="{{ $banner->title }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform ease-out duration-[7000ms]"
                                 :class="active === {{ $i }} ? 'scale-110' : 'scale-100'">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-primary-600 to-ink-900"></div>
                        @endif

                        {{-- Katmanlar (ortalı yazı için dengeli koyuluk) --}}
                        <div class="absolute inset-0 bg-ink-950/55"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/70 via-transparent to-ink-950/40"></div>
                        {{-- Dekoratif ışık lekeleri --}}
                        <div class="absolute -top-16 -right-10 w-72 h-72 rounded-full bg-primary-500/25 blur-3xl"></div>
                        <div class="absolute -bottom-20 right-1/3 w-72 h-72 rounded-full bg-sky-400/10 blur-3xl"></div>

                        {{-- İçerik (ortalı) --}}
                        <div class="relative h-full flex items-center justify-center text-center">
                            <div class="w-full max-w-3xl mx-auto px-6"
                                 x-show="active === {{ $i }}"
                                 x-transition:enter="transition ease-out duration-700 delay-100" x-transition:enter-start="opacity-0 translate-y-5" x-transition:enter-end="opacity-100 translate-y-0">
                                <div class="w-14 h-1.5 rounded-full bg-gradient-to-r from-primary-400 to-primary-600 mb-6 mx-auto"></div>
                                <h2 class="text-4xl md:text-6xl font-extrabold text-white leading-[1.05] drop-shadow-lg">{{ $banner->title }}</h2>
                                @if($banner->subtitle)
                                    <p class="mt-5 text-base md:text-xl text-ink-200 max-w-xl mx-auto">{{ $banner->subtitle }}</p>
                                @endif
                                @if($banner->button_text && $banner->link_url)
                                    <a href="{{ $banner->link_url }}"
                                       class="group/btn mt-8 inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-primary-500 to-primary-600 px-8 py-4 font-bold text-white shadow-lg shadow-primary-900/40 hover:shadow-xl hover:shadow-primary-600/40 hover:-translate-y-0.5 transition-all">
                                        {{ $banner->button_text }}
                                        <svg class="w-5 h-5 transition-transform group-hover/btn:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($banners->count() > 1)
                    {{-- Ok butonları --}}
                    <button @click="prev()" aria-label="Önceki"
                            class="absolute left-3 md:left-5 top-1/2 -translate-y-1/2 z-20 grid place-items-center w-11 h-11 md:w-12 md:h-12 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/25 text-white hover:bg-white/25 hover:scale-110 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button @click="next()" aria-label="Sonraki"
                            class="absolute right-3 md:right-5 top-1/2 -translate-y-1/2 z-20 grid place-items-center w-11 h-11 md:w-12 md:h-12 rounded-full bg-white/10 backdrop-blur-md ring-1 ring-white/25 text-white hover:bg-white/25 hover:scale-110 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </button>

                    {{-- Nokta göstergeleri --}}
                    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
                        @foreach($banners as $i => $banner)
                            <button @click="go({{ $i }})" aria-label="{{ $i + 1 }}. banner"
                                    :class="active === {{ $i }} ? 'w-8 bg-primary-500' : 'w-2.5 bg-white/50 hover:bg-white/80'"
                                    class="h-2.5 rounded-full transition-all duration-300"></button>
                        @endforeach
                    </div>
                @endif
                </div>
                @else
                    {{-- Banner yoksa: fallback hero --}}
                    <div class="relative h-80 md:h-[26rem] rounded-3xl overflow-hidden bg-gradient-to-br from-primary-600 to-ink-900 flex items-center">
                        <div class="px-8 md:px-14 max-w-lg">
                            <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">İş Makineleriniz İçin Doğru Parça</h2>
                            <a href="{{ route('search') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3 font-bold text-ink-900">Ürünleri Keşfet</a>
                        </div>
                    </div>
                @endif
    </section>

    {{-- Hero --}}
    <section class="bg-ink-950 relative overflow-hidden rounded-b-[2rem] md:rounded-b-[3rem] shadow-2xl shadow-ink-900/20">
        <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px, #fff 1px, transparent 0);background-size:32px 32px;"></div>
        <div class="mx-auto max-w-7xl px-4 py-16 md:py-24 relative">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-primary-600/20 text-primary-300 px-3 py-1 text-xs font-semibold ring-1 ring-primary-500/30">
                    Orijinal & Muadil Yedek Parça
                </span>
                <h1 class="mt-4 text-4xl md:text-5xl font-extrabold text-white leading-tight">
                    İş Makineleriniz İçin<br><span class="text-primary-500">Doğru Parça, Hızlı Tedarik</span>
                </h1>
                <p class="mt-4 text-lg text-ink-300">
                    Ekskavatör, yükleyici, dozer ve daha fazlası için hidrolik, motor, yürüyüş takımı ve filtre parçaları. Kurumsal fiyat avantajıyla.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('search') }}" class="inline-flex items-center gap-2 rounded-lg bg-primary-600 px-6 py-3 font-semibold text-white hover:bg-primary-700 transition">
                        Ürünleri Keşfet
                    </a>
                    <a href="#kategoriler" class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-6 py-3 font-semibold text-white ring-1 ring-white/20 hover:bg-white/20 transition">
                        Kategoriler
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Güven şeridi --}}
    <section class="bg-white border-b border-ink-200">
        <div class="mx-auto max-w-7xl px-4 grid grid-cols-2 md:grid-cols-4 divide-x divide-ink-100">
            @foreach([
                ['M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'Orijinal Kalite', 'Garantili parçalar'],
                ['M9.348 14.651a3.75 3.75 0 0 1 0-5.303m5.304 0a3.75 3.75 0 0 1 0 5.303m-7.425 2.122a6.75 6.75 0 0 1 0-9.546m9.546 0a6.75 6.75 0 0 1 0 9.546M5.106 18.894c-3.808-3.808-3.808-9.98 0-13.789m13.788 0c3.808 3.808 3.808 9.981 0 13.79M12 12h.008v.007H12V12Z', 'Geniş Stok', '50+ marka desteği'],
                ['m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z', 'Hızlı Sevkiyat', 'Aynı gün kargo'],
                ['M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z', 'Güvenli Alışveriş', 'Kurumsal fatura'],
            ] as $item)
                <div class="flex items-center gap-3 px-4 py-5">
                    <span class="grid place-items-center w-11 h-11 rounded-lg bg-primary-50 text-primary-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item[0] }}"/></svg>
                    </span>
                    <div>
                        <div class="font-semibold text-ink-900 text-sm">{{ $item[1] }}</div>
                        <div class="text-xs text-ink-500">{{ $item[2] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kategoriler --}}
    <section id="kategoriler" class="mx-auto max-w-7xl px-4 py-12">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900">Kategoriler</h2>
                <p class="text-ink-500 text-sm mt-1">Aradığınız parçayı kategoriden bulun</p>
            </div>
        </div>
        @php
            $catColors = [
                'bg-blue-50 text-blue-600 group-hover:bg-blue-600',
                'bg-red-50 text-red-600 group-hover:bg-red-600',
                'bg-amber-50 text-amber-600 group-hover:bg-amber-500',
                'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600',
                'bg-violet-50 text-violet-600 group-hover:bg-violet-600',
                'bg-cyan-50 text-cyan-600 group-hover:bg-cyan-600',
                'bg-rose-50 text-rose-600 group-hover:bg-rose-600',
                'bg-orange-50 text-orange-600 group-hover:bg-orange-600',
            ];
            $catIcons = [
                'Hidrolik Sistem' => 'M12 2.25c-4.28 3.9-6.75 7.02-6.75 10.06A6.75 6.75 0 0 0 12 21a6.75 6.75 0 0 0 6.75-8.69C18.75 9.27 16.28 6.15 12 2.25Z',
                'Motor Parçaları' => 'm3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z',
                'Yürüyüş Takımı' => 'M4.5 12a7.5 7.5 0 1 0 15 0 7.5 7.5 0 0 0-15 0Zm7.5-3.75v7.5m3.75-3.75h-7.5',
                'Filtreler' => 'M3.792 2.938A49 49 0 0 1 12 2.25c2.797 0 5.54.236 8.209.688a1.86 1.86 0 0 1 1.541 1.836v1.044a3 3 0 0 1-.879 2.121l-6.182 6.182a1.5 1.5 0 0 0-.439 1.061v2.927a3 3 0 0 1-1.658 2.683l-1.757.878A.75.75 0 0 1 9.75 21v-5.818a1.5 1.5 0 0 0-.44-1.06L3.13 7.938a3 3 0 0 1-.879-2.121V4.774c0-.897.64-1.673 1.542-1.836Z',
                'Elektrik Sistemi' => 'M3.75 13.5 14.25 2.25 12 9.75h8.25L9.75 21.75 12 13.5H3.75Z',
                'Fren & Debriyaj' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 4.5a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z',
                'Şanzıman & Aktarma' => 'M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26',
                'Kabin & Kaporta' => 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.125-.504 1.09-1.124a17.9 17.9 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-6m3.75-6.75h6.75c.621 0 1.125.504 1.125 1.125v3.375c0 .621-.504 1.125-1.125 1.125H14.25m2.25-6.75V6.375c0-.621-.504-1.125-1.125-1.125h-9.75c-.621 0-1.125.504-1.125 1.125v9.75c0 .621.504 1.125 1.125 1.125h.75',
            ];
            $defaultIcon = 'M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766';
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach($rootCategories->take(8) as $cat)
                <a href="{{ route('category.show', $cat) }}" class="group relative flex flex-col sm:flex-row items-center text-center sm:text-left gap-3 sm:gap-4 rounded-2xl border border-ink-200 bg-white p-4 hover:border-primary-300 hover:shadow-lg hover:-translate-y-0.5 transition">
                    <span class="grid place-items-center w-12 h-12 sm:w-14 sm:h-14 rounded-xl transition group-hover:text-white shrink-0 {{ $catColors[$loop->index % count($catColors)] }}">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $catIcons[$cat->name] ?? $defaultIcon }}"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm sm:text-base font-semibold text-ink-800 group-hover:text-primary-700 leading-tight">{{ $cat->name }}</span>
                        <span class="block text-xs text-ink-400 mt-0.5">{{ $cat->total_products }} ürün</span>
                    </span>
                    <svg class="hidden sm:block w-5 h-5 text-ink-200 ml-auto group-hover:text-primary-400 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Öne çıkan ürünler --}}
    @if($featured->isNotEmpty())
        <section class="bg-white border-y border-ink-200">
            <div class="mx-auto max-w-7xl px-4 py-12">
                <div class="flex items-end justify-between mb-6">
                    <h2 class="text-2xl font-extrabold text-ink-900">Öne Çıkan Ürünler</h2>
                    <a href="{{ route('search') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Tümü →</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($featured as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Yeni ürünler --}}
    @if($newest->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-12">
            <div class="flex items-end justify-between mb-6">
                <h2 class="text-2xl font-extrabold text-ink-900">Yeni Eklenenler</h2>
                <a href="{{ route('search', ['sort' => 'newest']) }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Tümü →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($newest as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Markalar --}}
    @if($brands->isNotEmpty())
        <section class="bg-white border-t border-ink-200">
            <div class="mx-auto max-w-7xl px-4 py-12">
                <h2 class="text-2xl font-extrabold text-ink-900 mb-6">Desteklenen Markalar</h2>
                <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach($brands as $brand)
                        <a href="{{ route('brand.show', $brand) }}" class="flex items-center justify-center h-20 rounded-xl border border-ink-200 bg-white px-4 font-bold text-ink-700 hover:border-primary-400 hover:text-primary-600 transition text-center">
                            @if($brand->logo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($brand->logo) }}" alt="{{ $brand->name }}" class="max-h-12 object-contain">
                            @else
                                {{ $brand->name }}
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
