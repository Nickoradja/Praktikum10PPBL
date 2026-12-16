<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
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
            'judul'        => ['required', 'string', 'max:200'],
            'penulis'      => ['required', 'string', 'max:100'],
            'penerbit'     => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'stok'         => ['required', 'integer', 'min:0'],
            // Cover opsional, maksimal 2 MB (2048 KB), format jpg/jpeg/png
            'cover'        => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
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
