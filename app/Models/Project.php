<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\categoryproject;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'category_project_id',
        'link',
    ];

    public function category()
    {
        return $this->belongsTo(
            categoryproject::class,
            'category_project_id');
    }

}
