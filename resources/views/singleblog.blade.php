@extends('layouts.app')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8 max-w-8xl mx-auto lg:px-6 lg:py-12 py-6">
        <div class="max-w-8xl mx-auto px-6 py-12">
            <h1 class="lg:text-4xl text-2xl font-bold mb-4">
                {{ $blog->title }}
            </h1>
            <div class=" lg:flex gap-4 text-black-500 lg:mb-8 mb-3">
                <div class="flex lg:gap-2">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2"
                            d="M7 17v1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-4a3 3 0 0 0-3 3Zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <a class=" font-semibold hover:text-primary transition-colors"
                        href="#"><span>{{ $blog->user?->name }}</span> </a>
                </div>

                <div class="flex lg:gap-2">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 20v-9l-4 1.125V20h4Zm0 0h8m-8 0V6.66667M16 20v-9l4 1.125V20h-4Zm0 0V6.66667M18 8l-6-4-6 4m5 1h2m-2 3h2" />
                    </svg>
                    <a href=""
                        class="font-semibold hover:text-primary transition-colors"><span>{{ $blog->category?->name }}</span>
                    </a>
                </div>

                <div class="flex gap-2">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 14H4m6.5 3L8 20m5.5-3 2.5 3M4.88889 17H19.1111c.4909 0 .8889-.4157.8889-.9286V4.92857C20 4.41574 19.602 4 19.1111 4H4.88889C4.39797 4 4 4.41574 4 4.92857V16.0714c0 .5129.39797.9286.88889.9286ZM13 14v-3h4v3h-4Z" />
                    </svg>
                    <a href="#" class="font-semibold hover:text-primary transition-colors">
                        @foreach ($blog->tags as $tag)
                            <span>
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </a>
                </div>

                <div class="flex gap-1">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                    </svg>
                    <a href="#"
                        class="font-semibold hover:text-primary transition-colors">{{ $blog->created_at->format('d M Y') }}</a>
                </div>
            </div>
            
            @if ($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" 
                alt="{{ $blog->title }}" 
                class="w-full lg:h-[500px] h-auto object-contain rounded-xl lg:my-8 my-2">
            @endif


            <article class="prose max-w-none [&_p:empty]:min-h-[1.5em]">
                {!! $blog->content !!}
            </article>

            //comment section
            <section class="mt-10">
                <h3 class="text-xl font-semibold mb-4">Komentar</h3>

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
        <div>
            <x-sidebar-blog :blogs="$relatedBlogs" />
        </div>
    </div>
@endsection
