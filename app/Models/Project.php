<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'location',
        'cover_image',
        'gallery_images',
        'is_featured',
    ];

    // Penting: Agar kolom JSON gallery dibaca sebagai Array oleh Laravel
    protected $casts = [
        'gallery_images' => 'array',
        'is_featured' => 'boolean',
    ];
    
    // Otomatis buat Slug saat create (Opsional, pake library sluggable lebih bagus, tapi ini cara manual simpel)
    protected static function boot() {
        parent::boot();
        static::creating(function ($project) {
            $project->slug = \Illuminate\Support\Str::slug($project->title);
        });
    }
}