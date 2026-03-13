<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCursoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'codigo' => ['required', 'string', 'max:50', 'unique:cursos,codigo'],
            'descripcion' => ['nullable', 'string'],
            'cupo' => ['required', 'integer', 'min:0'],
        ];
    }
}
