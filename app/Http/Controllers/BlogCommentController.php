<?php

namespace App\Http\Controllers;
use App\Models\Blog;

use Illuminate\Http\Request;

class BlogCommentController extends Controller
{
    public function store(Request $request, Blog $blog)
{
    // honeypot: bot biasanya mengisi field tersembunyi ini
    if ($request->filled('website')) {
        return back();
    }

    $data = $request->validate([
        'name' => 'required|string|max:60',
        'content' => 'required|string|max:1000',
    ]);

    $blog->blogComments()->create($data);

    return back()->with('success', 'Komentar terkirim dan menunggu persetujuan.');
}
}
