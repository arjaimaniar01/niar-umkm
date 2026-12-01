<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Project;
use App\Models\Categoryproject;
use App\Models\BlogComment;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogCommentController;

use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;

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
    
    $title = $category
        ? 'Portofolio ' . str($category)->headline() . ' UMKM Web Kita'
        : 'Portofolio Website dan Solusi Digital UMKM';
    $description = 'Lihat portofolio UMKM Web Kita berupa website, toko online, sistem kasir, otomatisasi, dan solusi digital bisnis.';

    SEOTools::setTitle($title);
    SEOTools::setDescription($description);
    SEOTools::setCanonical(route('portfolio'));
    SEOTools::opengraph()->setTitle($title);
    SEOTools::opengraph()->setDescription($description);
    SEOTools::twitter()->setTitle($title);
    SEOTools::twitter()->setDescription($description);

    return view('portfolio', compact('projects', 'categoryprojects', 'category'));

})->name('portfolio');


Route::get('/tentang-kami', function () {
    SEOTools::setTitle('Tentang UMKM Web Kita');
    SEOTools::setDescription('Kenali UMKM Web Kita, partner pembuatan website dan solusi digital yang membantu UMKM dan bisnis berkembang.');
    SEOTools::setCanonical(url('/tentang-kami'));
    return view('tentangkami');
});

Route::get('/layanan', function () {
    SEOTools::setTitle('Layanan Pembuatan Website dan Solusi Digital');
    SEOTools::setDescription('Layanan website profesional, toko online, sistem web, bisnis automation, dan AI untuk membantu bisnis berkembang.');
    SEOTools::setCanonical(url('/layanan'));
    return view('layananpage');
});

Route::get('/harga', function () {
    SEOTools::setTitle('Harga Jasa Pembuatan Website');
    SEOTools::setDescription('Lihat pilihan layanan dan harga jasa pembuatan website company profile, toko online, dan sistem web untuk bisnis.');
    SEOTools::setCanonical(url('/harga'));
    return view('harga');
});

Route::get('/artikel', function (Request $request) {
    //contoh:artikel?kategori=laravel
    $kategori = $request->query('kategori');

    $blogs = Blog::with('Category')
        ->where('status', 'published')
        ->when($kategori, function ($query, $kategori) {
                $query->whereHas('category', function ($q) use ($kategori) {
                    $q->where('slug', $kategori);
                });
            })
        ->latest()
        ->get();

    $categories = Category::latest()->get();
    
    $title = $kategori
        ? 'Artikel ' . str($kategori)->headline() . ' untuk Bisnis'
        : 'Artikel dan Insight untuk Bisnis';
    $description = 'Baca artikel UMKM Web Kita tentang website profesional, toko online, sistem kasir, otomasi bisnis, dan teknologi AI.';

    SEOTools::setTitle($title);
    SEOTools::setDescription($description);
    SEOTools::setCanonical(url('/artikel'));
    SEOTools::opengraph()->setTitle($title);
    SEOTools::opengraph()->setDescription($description);
    SEOTools::twitter()->setTitle($title);
    SEOTools::twitter()->setDescription($description);

    return view('artikelpage', compact('blogs', 'categories', 'kategori'));

})->name('artikelpage');

Route::get('/blog/{slug}', function ($slug) {

    $blog = Blog::with(['user', 'category', 'tags'])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

    $relatedBlogs = Blog::with(['category', 'tags']) 
    ->where('id', '!=', $blog->id)
    ->where('status', 'published')
      ->latest()
      ->take(5)
      ->get();

     // SEO
    SEOTools::setTitle($blog->title);

    $description = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($blog->content))), 160);
    SEOTools::setDescription($description);
    SEOTools::setCanonical(route('singleblog', $blog->slug));
    SEOMeta::setRobots('index, follow');

    // Open Graph
    SEOTools::opengraph()->setTitle($blog->title);

    SEOTools::opengraph()->setDescription($description);
    SEOTools::opengraph()->setUrl(route('singleblog', $blog->slug));
    if ($blog->image) {
        SEOTools::opengraph()->addImage(asset('storage/' . $blog->image));
    }
    SEOTools::twitter()->setTitle($blog->title);
    SEOTools::twitter()->setDescription($description);

    return view ('singleblog', compact('blog', 'relatedBlogs'));

})->name('singleblog');

Route::post('/artikel/{blog}/komentar', [BlogCommentController::class, 'store'])
    ->name('blog.comment.store');
