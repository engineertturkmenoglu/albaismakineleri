@extends('layouts.storefront')

@section('title', $title)

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6" x-data="{ filters: false }">
    <x-breadcrumb :items="[['label' => 'Arama']]" />

    <div class="mt-4 mb-6">
        <h1 class="text-2xl md:text-3xl font-extrabold text-ink-900">{{ $title }}</h1>
    </div>

    <div class="lg:grid lg:grid-cols-[260px_1fr] lg:gap-8">
        <button @click="filters = !filters" class="lg:hidden mb-4 w-full flex items-center justify-center gap-2 rounded-lg border border-ink-300 bg-white py-2.5 font-semibold text-ink-700">
            Filtrele & Sırala
        </button>

        <aside :class="filters ? 'block' : 'hidden'" class="lg:block mb-6 lg:mb-0">
            <div class="rounded-xl border border-ink-200 bg-white p-5 lg:sticky lg:top-40">
                @include('catalog.partials.filters', ['subcategories' => null, 'brands' => \App\Models\Brand::where('is_active', true)->orderBy('name')->get()])
            </div>
        </aside>

        <div>
            @include('catalog.partials.toolbar')
        </div>
    </div>
</div>
@endsection
