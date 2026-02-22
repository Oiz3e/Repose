@extends('layouts.main')

@section('content')

{{-- WRAPPER UTAMA --}}
{{-- Padding atas/bawah disesuaikan: pt-24 di mobile, pt-32 di desktop --}}
<div class="min-h-screen relative overflow-x-hidden bg-gray-50 pt-24 pb-12 md:pt-32 md:pb-24 font-sans text-gray-800">
    
    {{-- 1. BACKGROUND PATTERN --}}
    <div class="absolute inset-0 pointer-events-none" 
         style="background-image: radial-gradient(#86423B 1px, transparent 1px); background-size: 30px 30px; opacity: 0.05;">
    </div>

    {{-- Container utama diberi px-4 agar tidak nempel pinggir di HP --}}
    <div class="max-w-5xl mx-auto px-4 md:px-6 lg:px-8 relative z-10" data-aos="fade-up">
        
        {{-- Card Container --}}
        <div class="bg-white shadow-2xl border border-gray-200">
            
            {{-- Header --}}
            <div class="bg-[#86423B] px-5 py-5 md:px-8 md:py-6 flex flex-col md:flex-row justify-between items-start md:items-center">
                <h2 class="text-lg md:text-2xl font-black text-white uppercase tracking-wider flex items-center gap-3">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    ADD NEW PROJECT
                </h2>
                <a href="{{ route('projects.index') }}" class="interactable text-white/70 hover:text-white text-[10px] md:text-xs font-bold transition-all uppercase tracking-[0.2em] border-b border-transparent hover:border-white mt-3 md:mt-0 pb-1 self-end md:self-auto">
                    &larr; BACK TO LIST
                </a>
            </div>

            {{-- Padding Content dikurangi di mobile (p-5) --}}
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
                <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Grid Gap disesuaikan: gap-6 di mobile, gap-10 di desktop --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10">
                        
                        {{-- 1. Title --}}
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Project Title <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" placeholder="E.G. MODERN HOUSE BSD" 
                                class="interactable w-full bg-gray-50 border border-gray-300 p-3 md:p-4 text-gray-900 focus:border-[#86423B] focus:bg-white focus:outline-none transition-all duration-300 placeholder-gray-400 font-bold text-xs md:text-sm">
                        </div>

                        {{-- 2. Location --}}
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Location</label>
                            <input type="text" name="location" value="{{ old('location') }}" placeholder="E.G. TANGERANG SELATAN" 
                                class="interactable w-full bg-gray-50 border border-gray-300 p-3 md:p-4 text-gray-900 focus:border-[#86423B] focus:bg-white focus:outline-none transition-all duration-300 placeholder-gray-400 font-bold text-xs md:text-sm">
                        </div>

                        {{-- 3. Featured Toggle --}}
                        <div class="col-span-2 bg-gray-50 p-4 md:p-6 border border-gray-200 flex items-start gap-3 md:gap-4 hover:border-[#86423B] transition-colors duration-300">
                            <div class="flex items-center h-5 mt-0.5">
                                <input type="checkbox" name="is_featured" id="is_featured" class="interactable w-4 h-4 md:w-5 md:h-5 text-[#86423B] border-gray-300 focus:ring-[#86423B] rounded-none cursor-pointer" {{ old('is_featured') ? 'checked' : '' }}>
                            </div>
                            <div>
                                <label for="is_featured" class="block text-xs md:text-sm font-black text-gray-800 cursor-pointer uppercase tracking-wider interactable">Set as Featured Project?</label>
                                <p class="text-[10px] md:text-xs text-gray-500 mt-1 leading-relaxed">Jika dicentang, proyek ini akan muncul di <strong>Slider Besar</strong> halaman depan.</p>
                            </div>
                        </div>

                        {{-- Divider --}}
                        <div class="col-span-2 border-t border-gray-100 my-0 md:my-2"></div>

                        {{-- 4. Cover Image --}}
                        <div class="col-span-2 md:col-span-1" x-data="{ coverPreview: null }">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Cover Image (Utama) <span class="text-red-500">*</span></label>
                            
                            <div class="interactable relative border-2 border-dashed border-gray-300 p-6 md:p-8 hover:border-[#86423B] hover:bg-gray-50 transition-all duration-300 text-center group overflow-hidden min-h-[200px] md:min-h-[240px] flex flex-col justify-center items-center bg-white cursor-pointer">
                                
                                <input type="file" name="cover_image" accept="image/*" required id="cover_input"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
                                    @change="coverPreview = URL.createObjectURL($event.target.files[0])"
                                    :class="coverPreview ? 'hidden' : 'block'">
                                
                                {{-- Default State --}}
                                <div x-show="!coverPreview" class="text-gray-400 z-10 transition-opacity duration-300 group-hover:text-[#86423B]">
                                    <div class="mb-3 md:mb-4 mx-auto w-12 h-12 md:w-16 md:h-16 bg-gray-100 flex items-center justify-center group-hover:bg-[#86423B] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6 md:w-8 md:h-8" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                    </div>
                                    <p class="mt-1 text-xs md:text-sm font-bold uppercase tracking-wider">Click to upload</p>
                                    <p class="text-[9px] md:text-[10px] mt-1 text-gray-400">PNG, JPG up to 10MB</p>
                                </div>

                                {{-- Preview State --}}
                                <div x-show="coverPreview" class="absolute inset-0 z-10 bg-gray-100" style="display: none;">
                                    <img :src="coverPreview" class="w-full h-full object-cover">
                                    <label for="cover_input" class="absolute inset-0 bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-pointer">
                                        <p class="text-white font-bold text-[10px] md:text-xs uppercase tracking-[0.2em] border border-white px-4 md:px-6 py-2 md:py-3 hover:bg-white hover:text-black transition-colors">Change Image</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- 5. Gallery Images --}}
                        <div class="col-span-2 md:col-span-1" x-data="fileHandler()">
                            <label class="block text-[10px] md:text-xs font-black text-gray-500 uppercase tracking-[0.1em] mb-2 md:mb-3">Gallery Images (Multiple)</label>
                            
                            <div class="interactable relative border-2 border-dashed border-gray-300 p-4 hover:border-[#86423B] hover:bg-gray-50 transition-all duration-300 text-center group min-h-[200px] md:min-h-[240px] flex flex-col items-center bg-white">
                                
                                <input type="file" name="gallery_images[]" multiple accept="image/*" id="gallery_input" 
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                    :class="files.length > 0 ? 'hidden' : 'z-20'"
                                    @change="addFiles($event)">
                                
                                {{-- STATE 1: KOSONG --}}
                                <div x-show="files.length === 0" class="flex flex-col justify-center items-center h-full py-10 w-full cursor-pointer pointer-events-none">
                                    <div class="mb-3 md:mb-4 w-12 h-12 md:w-16 md:h-16 bg-gray-100 flex items-center justify-center group-hover:bg-[#86423B] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6 md:w-8 md:h-8 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <p class="mt-1 text-xs md:text-sm font-bold uppercase tracking-wider text-gray-500 group-hover:text-[#86423B]">Add Gallery Photos</p>
                                    <p class="text-[9px] md:text-[10px] text-gray-400 mt-1">Select multiple files</p>
                                </div>

                                {{-- STATE 2: ADA FILE --}}
                                <div x-show="files.length > 0" class="w-full h-full flex flex-col" style="display: none;">
                                    
                                    {{-- Grid Container: 2 Kolom di Mobile, 3 di Desktop --}}
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 w-full mb-4 overflow-y-auto max-h-[160px] custom-scrollbar pr-1">
                                        <template x-for="(file, index) in files" :key="index">
                                            <div class="relative aspect-square border border-gray-200 bg-gray-100 group/img">
                                                <img :src="file.url" class="w-full h-full object-cover">
                                                <div class="absolute inset-0 bg-[#86423B]/90 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity duration-200 cursor-pointer"
                                                     @click.stop="removeFile(index)">
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    {{-- Action Buttons --}}
                                    <div class="flex gap-2 md:gap-3 mt-auto pt-2">
                                        <label for="gallery_input" class="flex-1 bg-gray-100 border border-transparent text-gray-600 text-[9px] md:text-[10px] font-bold py-2 md:py-3 text-center uppercase tracking-[0.1em] cursor-pointer hover:bg-[#86423B] hover:text-white transition-all duration-300 select-none">
                                            + Add More
                                        </label>
                                        <div @click="clearAll()" 
                                             class="flex-1 bg-white border border-gray-200 text-gray-400 text-[9px] md:text-[10px] font-bold py-2 md:py-3 text-center uppercase tracking-[0.1em] cursor-pointer hover:border-red-500 hover:text-red-500 hover:bg-white transition-all duration-300 select-none">
                                            Clear All
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-8 md:mt-12 pt-6 md:pt-8 border-t border-gray-100 flex justify-end">
                        <button type="submit" 
                            class="interactable w-full md:w-auto bg-[#86423B] text-white font-bold py-3 md:py-4 px-8 md:px-10 border-2 border-[#86423B] hover:bg-white hover:text-[#86423B] transition-all duration-300 uppercase tracking-[0.2em] text-xs flex items-center justify-center gap-3 group shadow-lg hover:shadow-none">
                            <span class="group-hover:translate-x-1 transition-transform duration-300">Save Project</span>
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function fileHandler() {
        return {
            files: [],
            MAX_SIZE_MB: 100, // Sesuaikan dengan php.ini lu

            addFiles(e) {
                const selectedFiles = [...e.target.files];
                const currentTotalSize = this.files.reduce((acc, item) => acc + item.file.size, 0);
                const newTotalSize = selectedFiles.reduce((acc, file) => acc + file.size, 0);
                const totalSizeMB = (currentTotalSize + newTotalSize) / (1024 * 1024);

                if (totalSizeMB > this.MAX_SIZE_MB) {
                    alert(`Waduh! Total file kegedean bang.\nMaksimal upload: ${this.MAX_SIZE_MB}MB.\nTotal yang lu pilih: ${totalSizeMB.toFixed(2)}MB`);
                    e.target.value = ''; 
                    return; 
                }

                selectedFiles.forEach(file => {
                    this.files.push({
                        file: file,
                        url: URL.createObjectURL(file)
                    });
                });

                this.updateInput(document.getElementById('gallery_input'));
            },

            removeFile(index) {
                this.files.splice(index, 1);
                this.updateInput(document.getElementById('gallery_input'));
            },

            clearAll() {
                this.files = [];
                const input = document.getElementById('gallery_input');
                input.value = ''; 
            },

            updateInput(inputElement) {
                const dataTransfer = new DataTransfer();
                this.files.forEach(item => {
                    dataTransfer.items.add(item.file);
                });
                inputElement.files = dataTransfer.files;
            }
        }
    }
</script>

@endsection