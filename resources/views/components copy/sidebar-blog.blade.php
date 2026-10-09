@props(['blogs'])
    <div clas="border border-black absolute">
        <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm mt-4">
            <div class="flex items-center gap-2 mb-4">
                <span class="material-symbols-outlined text-primary text-[20px]">auto_stories</span>
                <h3 class="font-label-ui text-label-ui font-bold text-on-surface">Materi Pembelajaran Terkait</h3>
            </div>
            <div class="space-y-4">
                @foreach ($blogs as $blog )
                    <x-smallblog
                    :title="$blog->title" 
                    :image="$blog->image" 
                    :category="$blog->category?->name" 
                    :tag="$blog->tags->pluck('name')->join(', ')" 
                    :slug="$blog->slug"
                 />
                @endforeach
            </div>
        </div>
    </div>