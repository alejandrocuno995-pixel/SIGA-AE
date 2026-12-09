<?php

namespace App\Http\Requests;

use App\Models\CargaLectiva;
use Illuminate\Foundation\Http\FormRequest;

class GuardarNotasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $carga = CargaLectiva::findOrFail($this->route('idCarga'));
        $user = $this->user();

        return $user->hasRole('administrador')
            || ($user->docente && $user->docente->id_docente === $carga->id_docente);
    }

    public function rules(): array
    {
        return [
            'notas'     => ['required', 'array'],
            // Escala vigesimal 00-20, máximo 2 decimales, sin negativos
            'notas.*.*' => ['nullable', 'numeric', 'between:0,20', 'regex:/^\d{1,2}(\.\d{1,2})?$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'notas.*.*.between'  => 'Las notas deben estar entre 00 y 20.',
            'notas.*.*.numeric'  => 'Las notas deben ser numéricas.',
            'notas.*.*.regex'    => 'Formato de nota inválido (máx. 2 decimales).',
        ];
    }
}
