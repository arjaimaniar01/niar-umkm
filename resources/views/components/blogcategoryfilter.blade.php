@props(['category'])

<a
    href="{{ route('artikelpage', ['kategori' => $category->slug]) }}#blogposts"
    class="px-5 py-2.5 rounded-full
        {{ request('kategori') === $category->slug
            ? 'bg-primary text-white'
            : 'bg-surface-container text-on-surface' }}"
>
    {{ $category->name }}
</a>