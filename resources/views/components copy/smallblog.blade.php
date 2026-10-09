@props([
    'title',
    'image' => null,
    'category' => null,
    'tag' => null,
    'slug',
])

<a class="flex gap-3 group" href="/blog/{{ $slug }}">
    @if ($image)
        <img src="{{ asset('storage/' . $image) }}" 
             alt="" 
             class="w-20 h-20 rounded-xl border border-1 object-cover">
    @endif
    <div class="flex-1 min-w-0">
        <span
            class="inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-badge-tag text-badge-tag font-semibold">
            {{ $tag }}
        </span>
        <h4
            class="font-label-ui text-label-ui font-bold text-on-surface group-hover:text-primary transition-colors line-clamp-2 mt-1">
            {{ $title }}
        </h4>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full font-badge-tag text-badge-tag font-semibold border border-black">{{ $category }}</span>
    </div>
</a>
