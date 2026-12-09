<?php

namespace App\Http\Requests;

use App\Models\CourseOffering;
use App\Models\Evaluation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CriterioEvaluacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $offering = $this->route('offering');
        return $offering instanceof CourseOffering && $this->user()->hasPermission('notas.registrar')
            && ($this->user()->isAdmin() || ($this->user()->isTeacher() && $offering->teacher_id === $this->user()->id));
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_gradable' => $this->boolean('is_gradable'),
            'is_active' => $this->boolean('is_active'),
        ]);
        if ($this->input('type') === 'RECUPERACION' || ! $this->boolean('is_gradable') || ! $this->boolean('is_active')) {
            $this->merge(['weight' => 0]);
        }
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(Evaluation::TYPES))],
            'name' => ['required', 'string', 'max:150'],
            'weight' => ['required', 'numeric', 'between:0,100', 'decimal:0,2'],
            'sort_order' => ['required', 'integer', 'between:1,999'],
            'indicator_number' => ['nullable', 'integer', 'between:1,99'],
            'grade_number' => ['nullable', 'integer', 'between:1,99'],
            'is_gradable' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nombre', 'weight' => 'porcentaje', 'sort_order' => 'orden', 'type' => 'tipo'];
    }
}
