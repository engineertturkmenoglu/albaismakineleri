@extends('layouts.storefront')

@section('title', $category->name)

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6" x-data="{ filters: false }">
    <x-breadcrumb :items="collect($category->ancestors())->map(fn($a) => ['label' => $a->name, 'url' => route('category.show', $a)])->push(['label' => $category->name])->all()" />

    <div class="mt-4 mb-6">
        <h1 class="text-2xl md:text-3xl font-extrabold text-ink-900">{{ $category->name }}</h1>
        @if($category->description)
            <p class="mt-2 text-ink-500 max-w-3xl">{{ $category->description }}</p>
        @endif
    </div>

    <div class="lg:grid lg:grid-cols-[260px_1fr] lg:gap-8">
        {{-- Mobil filtre butonu --}}
        <button @click="filters = !filters" class="lg:hidden mb-4 w-full flex items-center justify-center gap-2 rounded-lg border border-ink-300 bg-white py-2.5 font-semibold text-ink-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z"/></svg>
            Filtrele & Sırala
        </button>

        {{-- Sidebar --}}
        <aside :class="filters ? 'block' : 'hidden'" class="lg:block mb-6 lg:mb-0">
            <div class="rounded-xl border border-ink-200 bg-white p-5 lg:sticky lg:top-40">
                @include('catalog.partials.filters', ['subcategories' => $category->children, 'brands' => $brands])
            </div>
        </aside>

        {{-- Ürünler --}}
        <div>
            @include('catalog.partials.toolbar')
        </div>
    </div>
</div>
@endsection
