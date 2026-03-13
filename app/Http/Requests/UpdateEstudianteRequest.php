<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEstudianteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('estudiante');
        if (is_object($id) && property_exists($id, 'id')) {
            $id = $id->id;
        }

        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('estudiantes', 'email')->ignore($id)],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ];
    }
}
