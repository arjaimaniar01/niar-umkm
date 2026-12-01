@extends('layouts.app')

@section('content')
    <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-start gap-8 px-4 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:py-12">
        <div class="min-w-0">
            <header class="mb-6">
                <h1 class="mb-4 text-3xl font-bold leading-tight text-on-surface sm:text-4xl">
                    {{ $blog->title }}
                </h1>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-600">
                    @if ($blog->user)
                        <span>{{ $blog->user->name }}</span>
                    @endif
                    @if ($blog->category)
                        <span>{{ $blog->category->name }}</span>
                    @endif
                    <time datetime="{{ $blog->created_at->toDateString() }}">
                        {{ $blog->created_at->format('d M Y') }}
                    </time>
                    @if ($blog->tags->isNotEmpty())
                        <span>{{ $blog->tags->pluck('name')->join(', ') }}</span>
                    @endif
                </div>
            </header>

            @if ($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}"
                    alt="{{ $blog->title }}"
                    class="my-6 max-h-[34rem] w-full rounded-xl bg-surface-container-low object-contain">
            @endif


            <article class="blog-content min-w-0">
                {!! $blog->content !!}
            </article>

            <section class="mt-12 border-t border-gray-200 pt-8">
                <h2 class="mb-4 text-2xl font-semibold">Komentar</h2>

                @if (session('success'))
                    <p class="text-green-600 mb-4">{{ session('success') }}</p>
                @endif

                <form method="POST" action="{{ route('blog.comment.store', $blog) }}" class="space-y-3 mb-8">
                    @csrf
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" class="w-full border rounded p-2" required>
                    @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    <textarea name="content" rows="4" placeholder="Tulis komentar..." class="w-full border rounded p-2" required>{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    <button class="inline-flex items-center justify-center bg-primary-container text-on-primary font-label-md text-label-md px-space-lg py-space-sm rounded-lg hover:bg-primary transition-all shadow-[0_2px_4px_rgba(17,17,17,0.04)]">Kirim</button>
                </form>

                @forelse ($blog->blogComments()->where('is_approved', true)->latest()->get() as $comment)
                    <div class="border-b py-3">
                        <p class="font-medium">{{ $comment->name }}
                            <span class="text-sm text-gray-500">· {{ $comment->created_at->diffForHumans() }}</span>
                        </p>
                        <p>{{ $comment->content }}</p>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada komentar.</p>
                @endforelse
            </section>


        </div>
        <aside class="min-w-0">
            <x-sidebar-blog :blogs="$relatedBlogs" />
        </aside>
    </div>
@endsection
