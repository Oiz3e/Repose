<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Boleh diakses (karena sudah dipagar auth di route/controller)
    }

    public function rules(): array
    {
        // Cek ini lagi create atau update
        // Kalau update, validasi gambar jadi 'nullable' (boleh kosong)
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'title'          => ['required', 'string', 'max:255'],
            'location'       => ['nullable', 'string', 'max:255'],
            
            // Penanda Unggulan (Checkbox)
            'is_featured'    => ['nullable'], 

            // Cover Image (Wajib pas create, Boleh kosong pas update)
            'cover_image'    => [$isUpdate ? 'nullable' : 'required', 'image', 'max:10240'],
            
            // Gallery (Array of images)
            'gallery_images.*' => ['nullable', 'image', 'max:10240'],
        ];
    }
}