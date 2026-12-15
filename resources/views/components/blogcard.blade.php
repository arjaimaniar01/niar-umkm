@props([
    'title' => '',
    'image' => null,
    'category' => 'Umum',
    'tag' => null,
    'content' => '',
    'userName' => 'Admin',
    'slug' => '#',
])

<article
    class="lesson-card group flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
    data-grade="12">
    <div class="relative aspect-video overflow-hidden bg-surface-container-high">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            data-alt="{{ $title }}"
           src="{{ $image ? asset('storage/' . $image) : asset('images/default.jpg') }}"/>
        
        @if($tag)
        <div class="absolute top-3 left-3">
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-badge-tag text-badge-tag">
                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                {{ $tag }}
            </span>
        </div>
        @endif

        <div
            class="absolute bottom-2 right-2 px-2.5 py-0.5 rounded-md bg-surface/90 text-on-surface font-badge-tag text-badge-tag backdrop-blur-sm">
            {{ $category ?? 'Umum' }}
        </div>
    </div>
    <div class="p-space-lg flex flex-col flex-1 justify-between gap-space-md border border-[1px]">
        <div class="space-y-2">
            <a href="{{ route('singleblog', $slug) }}"
                class="font-headline-xs text-headline-sm text-on-surface font-bold leading-snug group-hover:text-primary transition-colors">
                {{ Str::limit(strip_tags($title), 50) }}
            </a>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                {{ Str::limit(strip_tags($content), 120) }}
            </p>
        </div>
        <div class="pt-space-sm space-y-space-sm">
            <div class="flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
                <div class="flex items-center gap-2">
                    <span class="font-label-ui font-semibold text-label-ui text-on-surface">
                        {{ $userName ?? 'Admin' }}</span>
                </div>
            </div>
            <a class="w-full h-11 rounded-xl bg-primary/10 hover:bg-primary hover:text-on-primary text-primary font-label-ui text-label-ui flex items-center justify-center gap-2 transition-all"
                href="{{ route('singleblog', $slug) }}">
                <span class="text-sm">Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-[10px]">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
