@extends('layouts.main')

@section('content')

{{-- GLOBAL BACKGROUND --}}
{{-- Padding disesuaikan: pt-24 di mobile, pt-32 di desktop --}}
<div class="min-h-screen relative overflow-x-hidden bg-gray-50 pt-24 pb-12 md:pt-32 md:pb-24 font-sans text-gray-800">
    
    <div class="absolute inset-0 pointer-events-none" 
         style="background-image: radial-gradient(#86423B 1px, transparent 1px); background-size: 30px 30px; opacity: 0.05;">
    </div>

    {{-- Container diberi px-4 agar tidak nempel pinggir di HP --}}
    <div class="max-w-5xl mx-auto px-4 md:px-6 lg:px-8 relative z-10" data-aos="fade-up">
        
        {{-- Card Container --}}
        <div class="bg-white shadow-2xl border-2 border-gray-100 relative z-10">
            
            {{-- Header --}}
            <div class="bg-[#86423B] px-5 py-5 md:px-8 md:py-6 flex flex-col md:flex-row justify-between items-start md:items-center border-b-4 border-[#5e2d28]">
                <h2 class="text-lg md:text-2xl font-black text-white uppercase tracking-wider flex items-center gap-3">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    EDIT PROJECT
                </h2>
                <a href="{{ route('projects.index') }}" class="interactable text-white/80 hover:text-white text-[10px] md:text-sm font-bold transition-all uppercase tracking-[0.1em] border-b-2 border-transparent hover:border-white mt-3 md:mt-0 self-end md:self-auto">
                    &larr; BACK TO LIST
                </a>
            </div>

            {{-- Padding Content --}}
            <div class="p-5 md:p-8 lg:p-12">
                
                {{-- Error Handling --}}
                @if ($errors->any())
                    <div class="mb-6 md:mb-8 p-4 md:p-6 bg-red-50 border-l-4 border-red-600 text-red-800 shadow-sm">
                        <p class="font-black mb-2 uppercase text-xs md:text-sm tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Validation Error
                        </p>
                        <ul class="list-disc list-inside text-xs md:text-sm space-y-1 ml-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Start --}}
                <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Grid Gap Responsif --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10">
                        
                        {{-- 1. Title --}}
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Project Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $project->title) }}" placeholder="E.G. MODERN HOUSE BSD" 
                                class="interactable w-full bg-gray-50 border-2 border-gray-200 p-3 md:p-4 text-gray-900 focus:border-[#86423B] focus:bg-white focus:outline-none transition-all duration-300 placeholder-gray-400 font-bold text-xs md:text-base" required>
                        </div>

                        {{-- 2. Location --}}
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Location</label>
                            <input type="text" name="location" value="{{ old('location', $project->location) }}" placeholder="E.G. TANGERANG SELATAN" 
                                class="interactable w-full bg-gray-50 border-2 border-gray-200 p-3 md:p-4 text-gray-900 focus:border-[#86423B] focus:bg-white focus:outline-none transition-all duration-300 placeholder-gray-400 font-bold text-xs md:text-base">
                        </div>

                        {{-- 3. Featured Toggle --}}
                        <div class="col-span-2 bg-[#fffbeb] p-4 md:p-6 border-l-4 border-yellow-400 flex items-start gap-3 md:gap-4">
                            <div class="flex items-center h-5 mt-0.5">
                                <input type="checkbox" name="is_featured" id="is_featured" class="interactable w-4 h-4 md:w-5 md:h-5 text-[#86423B] border-gray-300 focus:ring-[#86423B] rounded-none cursor-pointer" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                            </div>
                            <div>
                                <label for="is_featured" class="block text-xs md:text-sm font-black text-gray-800 cursor-pointer uppercase tracking-wider interactable">Set as Featured Project?</label>
                                <p class="text-[10px] md:text-xs text-gray-500 mt-1 leading-relaxed">Jika dicentang, proyek ini akan muncul di <strong>Slider Besar</strong> halaman depan.</p>
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div class="col-span-2 border-t border-gray-200 my-0 md:my-2"></div>

                        {{-- 4. Cover Image --}}
                        <div class="col-span-2 md:col-span-1" x-data="{ coverPreview: '{{ asset('storage/' . $project->cover_image) }}', isNew: false }">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Cover Image (Utama)</label>
                            
                            <div class="interactable relative border-2 border-dashed border-gray-300 p-6 md:p-8 hover:border-[#86423B] hover:bg-gray-50 transition-all duration-300 text-center group overflow-hidden min-h-[200px] md:min-h-[240px] flex flex-col justify-center items-center bg-white cursor-pointer">
                                
                                <input type="file" name="cover_image" accept="image/*" id="cover_input"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
                                    @change="coverPreview = URL.createObjectURL($event.target.files[0]); isNew = true">
                                
                                {{-- Preview --}}
                                <div class="absolute inset-0 z-10 bg-gray-100">
                                    <img :src="coverPreview" class="w-full h-full object-cover">
                                    
                                    {{-- Overlay Edit --}}
                                    <label for="cover_input" class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer">
                                        <p class="text-white font-bold text-[10px] md:text-sm uppercase tracking-[0.2em] border border-white px-4 md:px-6 py-2 md:py-3 mb-2 hover:bg-white hover:text-black transition-colors">Change Image</p>
                                        <p class="text-white/60 text-[8px] md:text-[10px] uppercase tracking-widest" x-text="isNew ? 'New File Selected' : 'Current Image'"></p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- 5. Gallery Images --}}
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Manage Gallery</label>

                            <div class="border-2 border-gray-200 p-3 md:p-4 bg-gray-50 min-h-[200px] md:min-h-[240px] flex flex-col gap-4">
                                
                                {{-- A. FOTO LAMA (Mark to Delete) --}}
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <p class="text-[10px] font-bold uppercase text-gray-400 tracking-wider">Current Photos</p>
                                        <p class="text-[9px] text-gray-400 italic">Click trash to delete</p>
                                    </div>
                                    
                                    @if($project->gallery_images && count($project->gallery_images) > 0)
                                        {{-- Grid Responsif: 2 kolom mobile, 3 kolom desktop --}}
                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                            @foreach($project->gallery_images as $image)
                                                <div x-data="{ markedForDelete: false }" 
                                                     class="relative aspect-square border border-gray-300 group cursor-pointer transition-all duration-300"
                                                     :class="markedForDelete ? 'opacity-40 grayscale border-red-500' : 'bg-white'">
                                                    
                                                    <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover">
                                                    
                                                    {{-- Delete Overlay --}}
                                                    <div @click="markedForDelete = !markedForDelete" 
                                                         class="interactable absolute inset-0 flex items-center justify-center transition-colors duration-200"
                                                         :class="markedForDelete ? 'bg-red-900/20' : 'bg-black/0 group-hover:bg-black/40'">
                                                        
                                                        <div class="w-8 h-8 bg-white flex items-center justify-center shadow-lg transform scale-0 transition-transform duration-200"
                                                             :class="markedForDelete ? 'scale-100 text-red-600' : 'group-hover:scale-100 text-gray-800'">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        </div>
                                                    </div>

                                                    <input type="checkbox" name="delete_images[]" value="{{ $image }}" class="hidden" :checked="markedForDelete">
                                                    
                                                    <div x-show="markedForDelete" class="absolute top-0 left-0 w-full bg-red-600 text-white text-[8px] text-center font-bold uppercase py-1">
                                                        Marked
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="p-3 border border-dashed border-gray-300 text-center bg-white">
                                            <p class="text-[10px] text-gray-400">No existing photos.</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- B. FOTO BARU (Upload + Instant Delete) --}}
                                <div x-data="fileHandler()" class="flex-1 flex flex-col">
                                    <p class="text-[10px] font-bold uppercase text-[#86423B] mb-2 pt-4 border-t border-gray-200">Add New Photos</p>
                                    
                                    <div class="interactable relative border-2 border-dashed border-gray-300 hover:border-[#86423B] bg-white p-2 text-center cursor-pointer group flex-1 min-h-[100px] flex flex-col justify-center">
                                        
                                        {{-- INPUT FILE --}}
                                        <input type="file" name="gallery_images[]" multiple accept="image/*" id="gallery_input"
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                            :class="files.length > 0 ? 'hidden' : 'z-20'"
                                            @change="addFiles($event)">
                                        
                                        {{-- State Kosong --}}
                                        <div x-show="files.length === 0" class="pointer-events-none">
                                            <span class="text-gray-400 group-hover:text-[#86423B] text-[10px] md:text-xs font-bold uppercase transition-colors">+ Upload Files</span>
                                        </div>

                                        {{-- State Ada File --}}
                                        <div x-show="files.length > 0" class="absolute inset-0 z-10 bg-white flex flex-col p-1" style="display: none;">
                                            
                                            {{-- Scrollable Grid --}}
                                            <div class="flex-1 overflow-y-auto custom-scrollbar">
                                                <div class="grid grid-cols-2 md:grid-cols-3 gap-1">
                                                    <template x-for="(file, index) in files" :key="index">
                                                        <div class="relative aspect-square bg-gray-100 border border-gray-200 group/img">
                                                            <img :src="file.url" class="w-full h-full object-cover">
                                                            
                                                            {{-- TOMBOL SAMPAH --}}
                                                            <div class="absolute inset-0 bg-[#86423B]/80 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity duration-200 cursor-pointer z-20"
                                                                 @click.stop="removeFile(index)">
                                                                <svg class="w-4 h-4 md:w-5 md:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                            
                                            {{-- Add More / Reset Buttons --}}
                                            <div class="flex gap-1 mt-1">
                                                <label for="gallery_input" class="flex-1 bg-gray-800 text-white text-[8px] font-bold py-2 text-center uppercase tracking-wider cursor-pointer hover:bg-black transition-colors">
                                                    + Add More
                                                </label>
                                                <div @click="clearAll()" class="flex-1 bg-red-600 text-white text-[8px] font-bold py-2 text-center uppercase tracking-wider cursor-pointer hover:bg-red-700 transition-colors">
                                                    Clear New
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-8 md:mt-12 pt-6 md:pt-8 border-t-2 border-gray-100 flex justify-end">
                        <button type="submit" 
                            class="interactable w-full md:w-auto bg-[#86423B] text-white font-bold py-3 md:py-4 px-8 md:px-10 border-2 border-[#86423B] hover:bg-white hover:text-[#86423B] transition-all duration-300 uppercase tracking-[0.2em] text-xs flex items-center justify-center gap-3 group shadow-lg hover:shadow-none">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Update Project
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- JS Handler (Sama dengan Create) --}}
<script>
    function fileHandler() {
        return {
            files: [],
            MAX_SIZE_MB: 100, // Limit Size

            addFiles(e) {
                const selected = [...e.target.files];
                const currentTotalSize = this.files.reduce((acc, item) => acc + item.file.size, 0);
                const newTotalSize = selected.reduce((acc, file) => acc + file.size, 0);
                const totalSizeMB = (currentTotalSize + newTotalSize) / (1024 * 1024);

                if (totalSizeMB > this.MAX_SIZE_MB) {
                    alert(`Waduh! Total file kegedean bang.\nMaksimal upload: ${this.MAX_SIZE_MB}MB.\nTotal yang lu pilih: ${totalSizeMB.toFixed(2)}MB`);
                    e.target.value = ''; 
                    return; 
                }

                selected.forEach(file => {
                    this.files.push({ file: file, url: URL.createObjectURL(file) });
                });
                this.syncInput();
            },

            removeFile(index) {
                this.files.splice(index, 1);
                this.syncInput();
            },

            clearAll() {
                this.files = [];
                this.syncInput();
            },

            syncInput() {
                const dt = new DataTransfer();
                this.files.forEach(f => dt.items.add(f.file));
                document.getElementById('gallery_input').files = dt.files;
            }
        }
    }
</script>

@endsection