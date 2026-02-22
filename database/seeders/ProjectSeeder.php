<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Data 1: Proyek Featured (Unggulan)
        Project::create([
            'title' => 'Rumah Modern',
            'slug' => Str::slug('Rumah Modern') . '-' . uniqid(),
            'location' => 'Depok',
            'cover_image' => 'projects/covers/sample1.jpg', 
            'gallery_images' => ['projects/gallery/sample1-a.jpg', 'projects/gallery/sample1-b.jpg'], 
            'is_featured' => true,
        ]);

        // Data 2: Proyek Biasa
        Project::create([
            'title' => 'Office Space Tower',
            'slug' => Str::slug('Office Space Tower') . '-' . uniqid(),
            'location' => 'Jakarta Selatan',
            'cover_image' => 'projects/covers/sample2.jpg',
            'gallery_images' => ['projects/gallery/sample2-a.jpg'],
            'is_featured' => false,
        ]);
    }
}