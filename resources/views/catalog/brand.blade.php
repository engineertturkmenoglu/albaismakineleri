@extends('layouts.storefront')

@section('title', $brand->name.' Yedek Parçaları')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6" x-data="{ filters: false }">
    <x-breadcrumb :items="[['label' => 'Markalar'], ['label' => $brand->name]]" />

    <div class="mt-4 mb-6 flex items-center gap-4">
        @if($brand->logo)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($brand->logo) }}" alt="{{ $brand->name }}" class="h-14 object-contain">
        @endif
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-ink-900">{{ $brand->name }} Yedek Parçaları</h1>
            @if($brand->description)
                <p class="mt-1 text-ink-500 max-w-3xl">{{ $brand->description }}</p>
            @endif
        </div>
    </div>

    <div class="lg:grid lg:grid-cols-[260px_1fr] lg:gap-8">
        <button @click="filters = !filters" class="lg:hidden mb-4 w-full flex items-center justify-center gap-2 rounded-lg border border-ink-300 bg-white py-2.5 font-semibold text-ink-700">
            Filtrele & Sırala
        </button>

        <aside :class="filters ? 'block' : 'hidden'" class="lg:block mb-6 lg:mb-0">
            <div class="rounded-xl border border-ink-200 bg-white p-5 lg:sticky lg:top-40">
                @include('catalog.partials.filters', ['subcategories' => null, 'brands' => null])
            </div>
        </aside>

        <div>
            @include('catalog.partials.toolbar')
        </div>
    </div>
</div>
@endsection
