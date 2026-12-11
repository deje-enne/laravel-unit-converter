@props([
    'categories' => [],
    'activeCategory' => null,
])

<nav aria-label="Kategori Konversi">
    @foreach ($categories as $key => $label)
        @php($isActive = $activeCategory === $key)
        <a
            href="{{ route('converter.show', ['category' => $key]) }}"
            @if ($isActive) aria-current="page" @endif
        >
            {{ $isActive ? "[{$label}]" : $label }}
        </a>
        @unless ($loop->last)
            |
        @endunless
    @endforeach
</nav>