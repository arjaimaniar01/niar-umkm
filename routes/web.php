<?php

use Illuminate\Support\Facades\Route;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('home');
});

Route::get('/portfolio', function () {
    return view('portfolio');
});

Route::get('/tentang-kami', function () {
    return view('tentangkami');
});

Route::get('/layanan', function () {
    return view('layananpage');
});

Route::get('/harga', function () {
    return view('harga');
});

Route::get('/artikel', function () {
    $blogs = Blog::with([
        'user',
        'category',
        'tags'
    ])->get();

    return view('artikelpage', compact('blogs'));
});

Route::get('/blog/{slug}', function ($slug) {

    $blog = Blog::with(['user', 'category', 'tags'])
        ->where('slug', $slug)
        ->firstOrFail();

    $relatedBlogs = Blog::with(['category', 'tags']) 
    ->where('id', '!=', $blog->id)
    ->where('status', 'published')
      ->latest()
      ->take(5)
      ->get();

    return view ('singleblog', compact('blog', 'relatedBlogs'));

})->name('singleblog');
