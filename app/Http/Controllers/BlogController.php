<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOTools;

class BlogController extends Controller
{
    //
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
     SEOTools::setCanonical(
        url('/artikel/' . $artikel->slug)
    );

    SEOTools::opengraph()->setTitle($artikel->title);

    SEOTools::opengraph()->setDescription(
        Str::limit(strip_tags($artikel->content), 160)
    );

    if ($artikel->image) {
        SEOTools::opengraph()->addImage(
            asset('storage/' . $artikel->image)
        );
    }

    SEOTools::twitter()->setTitle($artikel->title);

    SEOTools::twitter()->setDescription(
        Str::limit(strip_tags($artikel->content), 160)
    );
    return view('blog.show', compact('blog'));
}