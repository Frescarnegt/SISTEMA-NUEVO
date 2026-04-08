<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ConsultarDocumentoRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fecha_inicio' => 'nullable|date|before_or_equal:fecha_fin',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'tipo_documento' => 'nullable|string|max:10|in:FACT,FPEQ,FCAM,FCAP,NDEB,NCRE',
            'estado' => 'nullable|string|max:10|in:VIGENTE,ANULADO,RECHAZADO',
            'nit_receptor' => 'nullable|string|max:20|regex:/^[0-9\-]+$/',
            'nit' => 'nullable|string|max:20|regex:/^[0-9\-]+$/',
            'password' => 'nullable|string|max:255',
            'password_fel' => 'nullable|string|max:255'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida',
            'fecha_inicio.before_or_equal' => 'La fecha de inicio debe ser anterior o igual a la fecha fin',
            'fecha_fin.date' => 'La fecha fin debe ser una fecha válida',
            'fecha_fin.after_or_equal' => 'La fecha fin debe ser posterior o igual a la fecha de inicio',
            'tipo_documento.in' => 'El tipo de documento debe ser: FACT, FPEQ, FCAM, FCAP, NDEB, NCRE',
            'estado.in' => 'El estado debe ser: VIGENTE, ANULADO, RECHAZADO',
            'nit_receptor.regex' => 'El NIT debe contener solo números y guiones'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'fecha_inicio' => 'fecha de inicio',
            'fecha_fin' => 'fecha de fin',
            'tipo_documento' => 'tipo de documento',
            'estado' => 'estado del documento',
            'nit_receptor' => 'NIT del receptor'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convertir fechas al formato correcto si es necesario
        if ($this->fecha_inicio) {
            $this->merge([
                'fecha_inicio' => date('Y-m-d', strtotime($this->fecha_inicio))
            ]);
        }

        if ($this->fecha_fin) {
            $this->merge([
                'fecha_fin' => date('Y-m-d', strtotime($this->fecha_fin))
            ]);
        }
    }
}