<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AnularDocumentoRequest extends FormRequest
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
            'numero_autorizacion' => 'required|string|max:255|regex:/^[A-F0-9\-]+$/i',
            'nit_receptor' => 'required|string|max:20|regex:/^[0-9\-]+$/',
            'observacion' => 'nullable|string|max:255',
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
            'numero_autorizacion.required' => 'El número de autorización es obligatorio',
            'numero_autorizacion.regex' => 'El número de autorización tiene un formato inválido',
            'nit_receptor.required' => 'El NIT del receptor es obligatorio',
            'nit_receptor.regex' => 'El NIT debe contener solo números y guiones',
            'observacion.max' => 'La observación no puede exceder 255 caracteres'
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
            'numero_autorizacion' => 'número de autorización',
            'nit_receptor' => 'NIT del receptor',
            'observacion' => 'observación de anulación'
        ];
    }
}