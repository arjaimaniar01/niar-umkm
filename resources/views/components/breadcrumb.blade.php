@props(['blog'])

<section class="w-full bg-surface-container-lowest shadow-sm py-6">
    <div class="max-w-7xl mx-auto px-6">
        <nav class="flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant flex-wrap mb-4">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="/">
                <span class="material-symbols-outlined text-[18px]">home</span> Beranda
            </a>
            <span class="text-outline-variant font-bold">/</span>
            <a class="hover:text-primary transition-colors" href="/materi">Materi</a>
            <span class="text-outline-variant font-bold">/</span>
            <a class="text-secondary font-medium hover:underline flex items-center gap-1" href="#">
                 {{ $blog->category->name }}
            </a>
            <span class="text-outline-variant font-bold">/</span>
            <span class="text-on-surface font-medium truncate max-w-md">{{ $blog->title }}</span>
        </nav>
    </div>
</section>
