@props(['items' => []])

<nav class="text-sm text-ink-500" aria-label="breadcrumb">
    <ol class="flex flex-wrap items-center gap-1.5">
        <li><a href="{{ route('home') }}" class="hover:text-primary-600">Ana Sayfa</a></li>
        @foreach($items as $item)
            <li class="text-ink-300">/</li>
            <li>
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-primary-600">{{ $item['label'] }}</a>
                @else
                    <span class="text-ink-800 font-medium">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
