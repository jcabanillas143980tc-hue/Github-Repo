<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Post;

class Category extends Model
{
        use HasFactory;
    // Allow mass assignment on the name field if needed
    protected $fillable = ['name'];

    // A category can have many posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
