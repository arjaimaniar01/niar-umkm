<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Categoryproject;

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

    public function categoryProject()
    {
        return $this->belongsTo(
            Categoryproject::class,
            'Category_project_id');
    }

}
