<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'judul'        => ['sometimes', 'required', 'string', 'max:200'],
            'penulis'      => ['sometimes', 'required', 'string', 'max:100'],
            'penerbit'     => ['sometimes', 'required', 'string', 'max:100'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'min:1000', 'max:' . date('Y')],
            'stok'         => ['sometimes', 'required', 'integer', 'min:0'],
            // Kirim file baru untuk mengganti cover lama
            'cover'        => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
            // Kirim remove_cover=1 untuk menghapus cover
            'remove_cover' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max'      => 'Ukuran cover maksimal 2 MB.',
            'cover.mimes'    => 'Format cover harus jpg, jpeg, atau png.',
            'cover.uploaded' => 'Cover gagal diunggah, periksa ukuran file.',
        ];
    }
}
