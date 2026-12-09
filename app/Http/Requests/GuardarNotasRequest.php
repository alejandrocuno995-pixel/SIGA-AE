<?php

namespace App\Http\Requests;

use App\Models\CourseOffering;
use Illuminate\Foundation\Http\FormRequest;

class GuardarNotasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $offering = $this->route('offering');
        return $offering instanceof CourseOffering && $this->user()->hasPermission('notas.registrar')
            && ($this->user()->isAdmin() || ($this->user()->isTeacher() && $offering->teacher_id === $this->user()->id));
    }

    public function rules(): array
    {
        return [
            'notas' => ['required', 'array'], 'notas.*' => ['required', 'array'],
            'notas.*.*' => ['nullable', 'numeric', 'between:0,20', 'regex:/^\d{1,2}(\.\d{1,2})?$/'],
        ];
    }

    public function messages(): array
    {
        return ['notas.*.*.between' => 'Las notas deben estar entre 0 y 20.', 'notas.*.*.regex' => 'Usa notas de 0 a 20 con un máximo de dos decimales.'];
    }
}
