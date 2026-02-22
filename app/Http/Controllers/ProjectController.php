<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request; // Ini biarin aja buat index/create
use App\Http\Requests\ProjectRequest; // <--- 1. WAJIB IMPORT INI
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin')->except(['index']);
    }

    public function index()
    {
        $projects = Project::orderBy('is_featured', 'desc')
                           ->latest()
                           ->paginate(12);
                           
        return view('pages.projects', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(ProjectRequest $request)
    {
        $data = $request->validated(); 
        
        // Handle Featured
        $data['is_featured'] = $request->has('is_featured');

        // Handle Cover
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('projects/covers', 'public');
        }

        // Handle Gallery
        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $galleryPaths[] = $file->store('projects/gallery', 'public');
            }
        }
        $data['gallery_images'] = $galleryPaths;

        // Slug Manual
        $data['slug'] = \Illuminate\Support\Str::slug($data['title']) . '-' . uniqid();

        Project::create($data);

        return redirect()->route('projects.index')->with('success', 'Project berhasil dibuat.');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $data = $request->validated();

        // Handle Featured
        $data['is_featured'] = $request->has('is_featured');

        // Handle Cover
        if ($request->hasFile('cover_image')) {
            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('projects/covers', 'public');
        }

        // Handle Gallery
        if ($request->hasFile('gallery_images')) {
            if ($project->gallery_images) {
                foreach ($project->gallery_images as $oldImg) {
                    Storage::disk('public')->delete($oldImg);
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $file) {
                $galleryPaths[] = $file->store('projects/gallery', 'public');
            }
            $data['gallery_images'] = $galleryPaths;
        } else {
            unset($data['gallery_images']);
        }

        // Update Slug
        if ($request->title != $project->title) {
            $data['slug'] = \Illuminate\Support\Str::slug($request->title) . '-' . uniqid();
        }

        $project->update($data);

        return redirect()->route('projects.index')->with('success', 'Project berhasil diupdate.');
    }

    public function destroy(Project $project)
    {
        if ($project->cover_image) Storage::disk('public')->delete($project->cover_image);
        
        if ($project->gallery_images) {
            foreach ($project->gallery_images as $img) Storage::disk('public')->delete($img);
        }
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project dihapus.');
    }
}