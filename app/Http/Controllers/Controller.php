<?php

namespace App\Http\Controllers;
use Artesaos\SEOTools\Facades\SEOTools;

abstract class Controller
{
    //
}

public function index()
{
    SEOTools::setTitle('UMKM Web Kita');
    SEOTools::setDescription('UMKM Web Kita adalah platform yang menyediakan layanan pembuatan website untuk UMKM, membantu mereka meningkatkan kehadiran online dan mengembangkan bisnis mereka.');
    SEOTools::setCanonical('https://umkmweb-kita.com');

    return view('home');
}

public function show($slug)
{
    $blog = Blog::where('slug', $slug)->firstOrFail();

    SEOTools::setTitle(
        $blog->meta_title ?: $blog->title
    );

    SEOTools::setDescription(
        $blog->meta_description
        ?: Str::limit(strip_tags($blog->content), 160)
    );

    return view('blog.show', compact('blog'));
}