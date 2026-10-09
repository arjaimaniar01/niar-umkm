<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = [
        'blog_id',
        'name',
        'content',
        'is_approved',
    ];

    public function blogs()
    {
        return $this->belongsTo(Blog::class);
    }
}
