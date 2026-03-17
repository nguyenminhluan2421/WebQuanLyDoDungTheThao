<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categories extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'sport_name', 
        'slug'
    ];

    // Tự động tạo slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name . '-' . $category->sport_name);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name . '-' . $category->sport_name);
            }
        });
    }
    public function products()
    {
        return $this->hasMany(Products::class, 'category_id');
    }
}
