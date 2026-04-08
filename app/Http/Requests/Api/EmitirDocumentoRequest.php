<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class EmitirDocumentoRequest extends FormRequest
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
            'nit_receptor' => 'required|string|max:20|regex:/^[0-9\-]+$/',
            'nombre_receptor' => 'required|string|max:255',
            'direccion_receptor' => 'required|string|max:255',
            'establecimiento' => 'required|integer|min:1',
            'items' => 'required|array|min:1|max:100',
            'items.*.cantidad' => 'required|numeric|min:0.01|max:999999.99',
            'items.*.descripcion' => 'required|string|max:255',
            'items.*.precio' => 'required|numeric|min:0|max:999999.99',
            'items.*.tipo' => 'required|in:B,S', // Bien o Servicio
            'items.*.descuento' => 'nullable|numeric|min:0|max:999999.99',
            'periodos' => 'nullable|integer|min:1|max:12',
            'abono' => 'nullable|numeric|min:0|max:999999.99',
            'fecha_fin' => 'nullable|date|after:today',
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
            'nit_receptor.required' => 'El NIT del receptor es obligatorio',
            'nit_receptor.regex' => 'El NIT debe contener solo números y guiones',
            'nombre_receptor.required' => 'El nombre del receptor es obligatorio',
            'direccion_receptor.required' => 'La dirección del receptor es obligatoria',
            'establecimiento.required' => 'El establecimiento es obligatorio',
            'establecimiento.integer' => 'El establecimiento debe ser un número entero',
            'establecimiento.min' => 'El establecimiento debe ser mayor a 0',
            'items.required' => 'Debe incluir al menos un item',
            'items.array' => 'Los items deben ser un arreglo',
            'items.min' => 'Debe incluir al menos un item',
            'items.max' => 'No puede incluir más de 100 items',
            'items.*.cantidad.required' => 'La cantidad es obligatoria para cada item',
            'items.*.cantidad.numeric' => 'La cantidad debe ser un número',
            'items.*.cantidad.min' => 'La cantidad debe ser mayor a 0',
            'items.*.descripcion.required' => 'La descripción es obligatoria para cada item',
            'items.*.precio.required' => 'El precio es obligatorio para cada item',
            'items.*.precio.numeric' => 'El precio debe ser un número',
            'items.*.precio.min' => 'El precio debe ser mayor o igual a 0',
            'items.*.tipo.required' => 'El tipo es obligatorio para cada item',
            'items.*.tipo.in' => 'El tipo debe ser B (Bien) o S (Servicio)',
            'periodos.integer' => 'Los períodos deben ser un número entero',
            'periodos.min' => 'Los períodos deben ser al menos 1',
            'periodos.max' => 'Los períodos no pueden ser más de 12',
            'abono.numeric' => 'El abono debe ser un número',
            'abono.min' => 'El abono debe ser mayor o igual a 0',
            'fecha_fin.date' => 'La fecha fin debe ser una fecha válida',
            'fecha_fin.after' => 'La fecha fin debe ser posterior al día de hoy'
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
            'nit_receptor' => 'NIT del receptor',
            'nombre_receptor' => 'nombre del receptor',
            'direccion_receptor' => 'dirección del receptor',
            'establecimiento' => 'establecimiento',
            'items' => 'items del documento',
            'periodos' => 'períodos de crédito',
            'abono' => 'abono inicial',
            'fecha_fin' => 'fecha de finalización'
        ];
    }
}