@props(['categoryproject'])
<a
    href="{{ route('portfolio', ['category' => $categoryproject->slug]) }}#studikasus"
    class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md
        {{ request('category') === $categoryproject->slug
            ? 'bg-primary text-white'
            : 'bg-surface-container text-on-surface hover:bg-surface-container-high' }}
        transition-all"
>
    {{ $categoryproject->name }}
</a>
