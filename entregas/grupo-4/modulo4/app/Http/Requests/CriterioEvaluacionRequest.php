<?php

namespace App\Http\Requests;

use App\Models\CargaLectiva;
use App\Models\CriterioEvaluacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CriterioEvaluacionRequest extends FormRequest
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
            'tipo'             => ['required', Rule::in(array_keys(CriterioEvaluacion::TIPOS))],
            'nombre'           => ['required', 'string', 'max:150'],
            'numero_indicador' => ['nullable', 'integer', 'min:1', 'max:99'],
            'numero_nota'      => ['nullable', 'integer', 'min:1', 'max:99'],
            'porcentaje'       => ['required', 'numeric', 'between:0,100'],
            'orden'            => ['required', 'integer', 'min:1', 'max:999'],
            'es_calificable'   => ['sometimes', 'boolean'],
            'estado'           => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'porcentaje.between' => 'El porcentaje debe estar entre 0 y 100.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'es_calificable' => $this->boolean('es_calificable'),
            'estado'         => $this->has('estado') ? $this->boolean('estado') : true,
        ]);
    }
}
