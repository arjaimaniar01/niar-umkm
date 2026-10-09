<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Project;
use App\Models\Categoryproject;
use App\Models\BlogComment;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogCommentController;

use Artesaos\SEOTools\Facades\SEOTools;

use App\Http\Controllers\CategoryController;

Route::get('/', [HomeController::class, 'index']) ->name('home');


Route::get('/portfolio', function (Request $request) {
    $category = $request->query('category');

    $projects = Project::with('Categoryproject')
        ->when($category, function ($query, $category) {
                $query->whereHas('categoryproject', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
        ->get();

    $categoryprojects = Categoryproject::all();
    
    return view('portfolio', compact('projects', 'categoryprojects', 'category'));

})->name('portfolio');


Route::get('/tentang-kami', function () {
    return view('tentangkami');
});

Route::get('/layanan', function () {
    return view('layananpage');
});

Route::get('/harga', function () {
    return view('harga');
});

Route::get('/artikel', function (Request $request) {
    //contoh:artikel?kategori=laravel
    $kategori = $request->query('kategori');

    $blogs = Blog::with('Category')
        ->when($kategori, function ($query, $kategori) {
                $query->whereHas('category', function ($q) use ($kategori) {
                    $q->where('slug', $kategori);
                });
            })
        ->get();

    $categories = Category::all();
    
    return view('artikelpage', compact('blogs', 'categories', 'kategori'));

})->name('artikelpage');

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

     // SEO
    SEOTools::setTitle($blog->title);

    SEOTools::setDescription(
        Str::limit(strip_tags($blog->content), 160)
    );

    // Open Graph
    SEOTools::opengraph()->setTitle($blog->title);

    SEOTools::opengraph()->setDescription(
        Str::limit(strip_tags($blog->content), 160)
    );

    return view ('singleblog', compact('blog', 'relatedBlogs'));

})->name('singleblog');

Route::post('/artikel/{blog}/komentar', [BlogCommentController::class, 'store'])
    ->name('blog.comment.store');
