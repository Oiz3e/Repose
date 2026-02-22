<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project; // Pastikan Model Project di-import

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();

        return view('pages.home', compact('featuredProjects'));
    }
}