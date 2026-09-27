<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoryproject extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function Categoryprojects()
    {
        return $this->hasMany(
            Project::class,
            'category_project_id'
        );
    }
}
