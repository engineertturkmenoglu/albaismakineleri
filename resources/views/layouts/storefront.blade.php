<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ana Sayfa') — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'İş makineleri yedek parçaları — hidrolik, motor, yürüyüş takımı, filtre ve daha fazlası. Kurumsal tedarik.')">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <script>window.__CART__ = @json($cartSummary);</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-50 font-sans text-ink-800 antialiased">
<div x-data="{ mobileMenu: false, mobileSearch: false }">

    {{-- Üst şerit --}}
    <div class="bg-ink-950 text-ink-300 text-xs">
        <div class="mx-auto max-w-7xl px-4 py-2 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="tel:+902120000000" class="hidden sm:flex items-center gap-1.5 hover:text-white transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                    +90 212 000 00 00
                </a>
                <a href="mailto:info@albaismakineleri.com" class="hidden md:flex items-center gap-1.5 hover:text-white transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    info@albaismakineleri.com
                </a>
                <span class="text-primary-400 font-medium">Kurumsal Yedek Parça Tedariği</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-white transition">Siparişlerim</a>
                    @if(auth()->user()->is_admin)
                        <a href="/admin" class="hover:text-white transition">Yönetim</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="hover:text-white transition">Çıkış</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white transition">Giriş Yap</a>
                    <a href="{{ route('register') }}" class="hover:text-white transition">Üye Ol</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Ana header --}}
    <header class="bg-white sticky top-0 z-40 shadow-[0_10px_30px_-18px_rgba(15,23,42,0.35)]">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex items-center gap-4 h-20">
                {{-- Hamburger (mobil) --}}
                <button @click="mobileMenu = true" class="lg:hidden -ml-1 p-2 text-ink-700" aria-label="Menü">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="grid place-items-center w-10 h-10 rounded-lg bg-primary-600 text-white font-black text-lg">A</span>
                    <span class="leading-tight">
                        <span class="block font-extrabold text-ink-900 text-lg">ALBA</span>
                        <span class="block text-[11px] font-semibold tracking-widest text-ink-500 uppercase">İş Makineleri</span>
                    </span>
                </a>

                {{-- Arama (desktop) --}}
                <form action="{{ route('search') }}" method="GET" class="hidden md:flex flex-1 max-w-2xl mx-auto"
                      x-data="searchBox(@js(request('q')))" @click.outside="close()" @keydown.escape="close()">
                    <div class="relative w-full">
                        <input type="text" name="q" x-model="q" @input="onInput()" @focus="results.length && (open = true)" autocomplete="off"
                               placeholder="Parça adı, OEM no veya stok kodu ile ara..."
                               class="w-full rounded-lg border-ink-300 pl-4 pr-28 py-3 text-sm focus:border-primary-500 focus:ring-primary-500">
                        <button class="absolute right-1.5 top-1.5 bottom-1.5 px-5 rounded-md bg-primary-600 text-white text-sm font-semibold hover:bg-primary-700 transition">
                            Ara
                        </button>
                        @include('partials.search-dropdown')
                    </div>
                </form>

                <div class="flex items-center gap-1 ml-auto">
                    {{-- Arama toggle (mobil) --}}
                    <button @click="mobileSearch = !mobileSearch" class="md:hidden p-2.5 text-ink-700" aria-label="Ara">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    </button>

                    {{-- Hesap --}}
                    <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="hidden sm:flex items-center gap-2 p-2.5 rounded-lg hover:bg-ink-100 transition">
                        <svg class="w-6 h-6 text-ink-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                        <span class="text-sm leading-tight hidden xl:block">
                            <span class="block text-ink-500 text-xs">{{ auth()->check() ? 'Merhaba' : 'Hesabım' }}</span>
                            <span class="block font-semibold text-ink-900">{{ auth()->check() ? \Illuminate\Support\Str::limit(auth()->user()->name, 10) : 'Giriş / Üye Ol' }}</span>
                        </span>
                    </a>

                    {{-- Sepet (yalnızca alışveriş açıkken) --}}
                    @if($shoppingEnabled)
                    <button type="button" @click="$store.cart.toggle()" class="relative flex items-center gap-2 p-2.5 rounded-lg hover:bg-ink-100 transition">
                        <span class="relative">
                            <svg class="w-6 h-6 text-ink-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                            <span x-cloak x-show="$store.cart.count > 0" x-transition data-cart-badge
                                  class="absolute -top-2 -right-2 grid place-items-center min-w-5 h-5 px-1 rounded-full bg-primary-600 text-white text-[11px] font-bold"
                                  x-text="$store.cart.count"></span>
                        </span>
                        <span class="text-sm font-semibold text-ink-900 hidden xl:block">Sepetim</span>
                    </button>
                    @endif
                </div>
            </div>

            {{-- Arama (mobil, açılır) --}}
            <div x-show="mobileSearch" x-collapse class="md:hidden pb-3" x-cloak>
                <form action="{{ route('search') }}" method="GET" class="relative"
                      x-data="searchBox(@js(request('q')))" @click.outside="close()" @keydown.escape="close()">
                    <input type="text" name="q" x-model="q" @input="onInput()" @focus="results.length && (open = true)" autocomplete="off" placeholder="Parça ara..."
                           class="w-full rounded-lg border-ink-300 pl-4 pr-20 py-2.5 text-sm focus:border-primary-500 focus:ring-primary-500">
                    <button class="absolute right-1.5 top-1.5 bottom-1.5 px-4 rounded-md bg-primary-600 text-white text-sm font-semibold">Ara</button>
                    @include('partials.search-dropdown')
                </form>
            </div>
        </div>

        {{-- Kategori navigasyonu (desktop) --}}
        <nav class="hidden lg:block border-t border-ink-200 bg-white">
            <div class="mx-auto max-w-7xl px-4">
                <ul class="flex items-center gap-1">
                    <li class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-2 px-3 py-3 text-sm font-bold text-white bg-primary-600 hover:bg-primary-700 rounded-t-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                            Tüm Kategoriler
                        </button>
                        <div x-show="open" x-transition x-cloak class="absolute left-0 top-full w-72 bg-white border border-ink-200 rounded-b-lg shadow-xl z-50 py-2">
                            @foreach($menuCategories as $cat)
                                <a href="{{ route('category.show', $cat) }}" class="flex items-center justify-between px-4 py-2 text-sm text-ink-700 hover:bg-primary-50 hover:text-primary-700">
                                    {{ $cat->name }}
                                    @if($cat->children->isNotEmpty())
                                        <span class="text-ink-400">{{ $cat->children->count() }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </li>
                    @foreach($menuCategories->take(7) as $cat)
                        <li class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <a href="{{ route('category.show', $cat) }}" class="flex items-center gap-1 px-3 py-3 text-sm font-medium text-ink-700 hover:text-primary-600">
                                {{ $cat->name }}
                                @if($cat->children->isNotEmpty())
                                    <svg class="w-4 h-4 text-ink-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                @endif
                            </a>
                            @if($cat->children->isNotEmpty())
                                <div x-show="open" x-transition x-cloak class="absolute left-0 top-full w-64 bg-white border border-ink-200 rounded-b-lg shadow-xl z-50 py-2">
                                    @foreach($cat->children as $child)
                                        <a href="{{ route('category.show', $child) }}" class="block px-4 py-2 text-sm text-ink-600 hover:bg-primary-50 hover:text-primary-700">{{ $child->name }}</a>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </header>

    {{-- Mobil off-canvas menü --}}
    <div x-show="mobileMenu" x-cloak class="fixed inset-0 z-50 lg:hidden" x-transition.opacity>
        <div class="absolute inset-0 bg-black/50" @click="mobileMenu = false"></div>
        <div class="absolute left-0 top-0 h-full w-80 max-w-[85%] bg-white shadow-xl overflow-y-auto"
             x-show="mobileMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
            <div class="flex items-center justify-between p-4 border-b border-ink-200 bg-ink-950 text-white">
                <span class="font-bold">Kategoriler</span>
                <button @click="mobileMenu = false" class="p-1"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg></button>
            </div>
            <nav class="p-2">
                @foreach($menuCategories as $cat)
                    <div x-data="{ sub: false }" class="border-b border-ink-100">
                        <div class="flex items-center">
                            <a href="{{ route('category.show', $cat) }}" class="flex-1 px-3 py-3 font-medium text-ink-800">{{ $cat->name }}</a>
                            @if($cat->children->isNotEmpty())
                                <button @click="sub = !sub" class="p-3 text-ink-400"><svg class="w-5 h-5 transition" :class="sub && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg></button>
                            @endif
                        </div>
                        @if($cat->children->isNotEmpty())
                            <div x-show="sub" x-collapse x-cloak class="pl-4 pb-2">
                                @foreach($cat->children as $child)
                                    <a href="{{ route('category.show', $child) }}" class="block px-3 py-2 text-sm text-ink-600">{{ $child->name }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>
            <div class="p-4 border-t border-ink-200 space-y-2">
                @auth
                    <a href="{{ route('orders.index') }}" class="block px-3 py-2 rounded-lg bg-ink-100 font-medium text-center">Siparişlerim</a>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg bg-primary-600 text-white font-medium text-center">Giriş Yap</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg bg-ink-100 font-medium text-center">Üye Ol</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Flash mesajları --}}
    @if(session('success') || session('error'))
        <div class="mx-auto max-w-7xl px-4 pt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
            @if(session('success'))
                <div class="flex items-center justify-between gap-3 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-600">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center justify-between gap-3 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="text-red-600">&times;</button>
                </div>
            @endif
        </div>
    @endif

    {{-- İçerik --}}
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 bg-ink-950 text-ink-300">
        <div class="mx-auto max-w-7xl px-4 py-12 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="grid place-items-center w-10 h-10 rounded-lg bg-primary-600 text-white font-black text-lg">A</span>
                    <span class="font-extrabold text-white text-lg">ALBA İş Makineleri</span>
                </div>
                <p class="text-sm leading-relaxed text-ink-400">İş makineleri için orijinal ve muadil yedek parça tedariğinde güvenilir çözüm ortağınız.</p>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3">Kategoriler</h4>
                <ul class="space-y-2 text-sm">
                    @foreach($menuCategories->take(6) as $cat)
                        <li><a href="{{ route('category.show', $cat) }}" class="hover:text-primary-400 transition">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3">Kurumsal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-primary-400 transition">Ana Sayfa</a></li>
                    <li><a href="{{ route('search') }}" class="hover:text-primary-400 transition">Tüm Ürünler</a></li>
                    @if($shoppingEnabled)<li><a href="{{ route('cart.index') }}" class="hover:text-primary-400 transition">Sepetim</a></li>@endif
                    @auth<li><a href="{{ route('orders.index') }}" class="hover:text-primary-400 transition">Siparişlerim</a></li>@endauth
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3">İletişim</h4>
                <ul class="space-y-2 text-sm text-ink-400">
                    <li>+90 212 000 00 00</li>
                    <li>info@albaismakineleri.com</li>
                    <li>İstanbul, Türkiye</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-ink-800">
            <div class="mx-auto max-w-7xl px-4 py-4 text-xs text-ink-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} Alba İş Makineleri. Tüm hakları saklıdır.</span>
                <span>Fiyatlara KDV dahil değildir. Kurumsal B2B satış.</span>
            </div>
        </div>
    </footer>
</div>

@if($shoppingEnabled)
<div x-data>
{{-- Toast bildirimleri --}}
<div class="fixed top-4 right-4 z-[70] w-80 max-w-[calc(100vw-2rem)] space-y-2">
    <template x-for="t in $store.cart.toasts" :key="t.id">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="flex items-start gap-3 rounded-xl bg-white shadow-lg border p-4"
             :class="t.type === 'error' ? 'border-red-200' : 'border-green-200'">
            <span class="grid place-items-center w-8 h-8 rounded-full shrink-0"
                  :class="t.type === 'error' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'">
                <svg x-show="t.type !== 'error'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                <svg x-show="t.type === 'error'" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </span>
            <p class="flex-1 text-sm font-medium text-ink-800 pt-1" x-text="t.message"></p>
            <button @click="$store.cart.dismiss(t.id)" class="text-ink-400 hover:text-ink-700 text-lg leading-none">&times;</button>
        </div>
    </template>
</div>

{{-- Kayan mini sepet --}}
<div x-cloak x-show="$store.cart.drawerOpen" class="fixed inset-0 z-[65]">
    <div class="absolute inset-0 bg-black/50" x-show="$store.cart.drawerOpen" x-transition.opacity @click="$store.cart.close()"></div>
    <div class="absolute right-0 top-0 h-full w-96 max-w-[90%] bg-white shadow-2xl flex flex-col"
         x-show="$store.cart.drawerOpen"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
        <div class="flex items-center justify-between p-4 border-b border-ink-200 bg-ink-950 text-white">
            <span class="font-bold flex items-center gap-2">
                Sepetim
                <span x-show="$store.cart.count > 0" x-text="'('+$store.cart.count+')'" class="text-primary-400"></span>
            </span>
            <button @click="$store.cart.close()" class="p-1 hover:text-primary-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg></button>
        </div>

        {{-- Boş durum --}}
        <div x-show="$store.cart.isEmpty()" class="flex-1 grid place-items-center p-8 text-center">
            <div>
                <svg class="w-16 h-16 mx-auto text-ink-200" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                <p class="mt-4 font-semibold text-ink-700">Sepetiniz boş</p>
                <button @click="$store.cart.close()" class="mt-4 inline-flex rounded-lg bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-700">Alışverişe Başla</button>
            </div>
        </div>

        {{-- Ürünler --}}
        <div x-show="!$store.cart.isEmpty()" class="flex-1 overflow-y-auto p-4 space-y-3">
            <template x-for="item in $store.cart.list()" :key="item.id">
                <div class="flex gap-3 rounded-xl border border-ink-200 p-3">
                    <a :href="item.url" class="shrink-0 w-16 h-16 rounded-lg bg-ink-50 overflow-hidden grid place-items-center">
                        <img :src="item.image_url" x-show="item.image_url" class="w-full h-full object-cover" alt="">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a :href="item.url" class="block text-sm font-medium text-ink-800 line-clamp-2 hover:text-primary-600" x-text="item.name"></a>
                        <div class="text-xs text-ink-500 mt-0.5" x-text="item.price_formatted"></div>
                        <div class="mt-2 flex items-center justify-between">
                            <div class="flex items-center rounded-lg border border-ink-300 overflow-hidden" :class="$store.cart.isLoading(item.id) && 'opacity-50 pointer-events-none'">
                                <button @click="$store.cart.dec(item.id)" class="px-2.5 py-1 text-ink-600 hover:bg-ink-50">−</button>
                                <span class="w-8 text-center text-sm font-semibold" x-text="item.qty"></span>
                                <button @click="$store.cart.inc(item.id)" class="px-2.5 py-1 text-ink-600 hover:bg-ink-50">+</button>
                            </div>
                            <span class="text-sm font-bold text-ink-900" x-text="item.line_total_formatted"></span>
                        </div>
                    </div>
                    <button @click="$store.cart.remove(item.id)" class="self-start text-ink-300 hover:text-red-600" title="Kaldır">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </template>
        </div>

        {{-- Özet + aksiyonlar --}}
        <div x-show="!$store.cart.isEmpty()" class="border-t border-ink-200 p-4 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-ink-500">Ara Toplam</span>
                <span class="text-xl font-extrabold text-ink-900" x-text="$store.cart.subtotal"></span>
            </div>
            <p class="text-xs text-ink-400">KDV ödeme adımında eklenir.</p>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('cart.index') }}" class="text-center rounded-lg border border-ink-300 py-3 text-sm font-semibold text-ink-700 hover:bg-ink-50">Sepeti Aç</a>
                <a href="{{ route('checkout.index') }}" class="text-center rounded-lg bg-primary-600 py-3 text-sm font-bold text-white hover:bg-primary-700">Ödemeye Geç</a>
            </div>
        </div>
    </div>
</div>

</div>
@endif

<style>[x-cloak]{display:none!important}</style>
@stack('scripts')
</body>
</html>
