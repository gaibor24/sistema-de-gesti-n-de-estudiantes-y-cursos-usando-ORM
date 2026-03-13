<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCursoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('curso');
        if (is_object($id) && property_exists($id, 'id')) {
            $id = $id->id;
        }

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'codigo' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('cursos', 'codigo')->ignore($id)],
            'descripcion' => ['nullable', 'string'],
            'cupo' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }
}
