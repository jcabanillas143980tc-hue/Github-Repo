<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Post extends Model
{
    use HasFactory;
    // Allow mass assignment for these fields
    protected $fillable = ['title', 'body', 'category'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}