<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            
            $table->string('title');              // Judul Proyek
            $table->string('slug')->unique();     // SEO friendly URL
            $table->string('location')->nullable(); // Lokasi (sesuai request)
            
            // Gambar
            $table->string('cover_image')->nullable(); // Foto utama untuk Card & Thumbnail Slider
            $table->json('gallery_images')->nullable(); // Array foto-foto lain untuk popup slider
            
            // Penanda
            $table->boolean('is_featured')->default(false)->index(); // Penanda untuk slider di Landing Page
            
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('projects');
    }
};