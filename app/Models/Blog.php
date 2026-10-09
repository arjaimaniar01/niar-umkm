<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Blog;
use App\Models\BlogComment;

use Parallax\FilamentComments\Models\Comment;
use Parallax\FilamentComments\Models\Traits\HasFilamentComments;

class Blog extends Model
{
    use HasFactory;

    use HasFilamentComments;

    protected $fillable = [
        'title',
        'content',
        'image',
        'tags',
        'user_id',
        'category_id',
        'status',
        'slug',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
     public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
    public function blogcomments()
    {
        return $this->hasMany(BlogComment::class);
    }
}
