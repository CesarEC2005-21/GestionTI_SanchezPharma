<?php

namespace App\Http\Requests\Sede;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSedeRequest extends FormRequest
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
            'nombre' => [
                'required',
                'string',
                'max:50',
                Rule::unique('sedes', 'nombre')->ignore($this->sede->id)
            ],
            'direccion' => 'nullable|string|max:100',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'telefono' => 'nullable|string|max:9|regex:/^[0-9]{7,9}$/',
            'estado' => ['required', Rule::in(['abierto', 'cerrado'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la sede es obligatorio',
            'nombre.max' => 'El nombre no debe exceder los 50 caracteres',
            'nombre.unique' => 'Ya existe una sede con este nombre',
            'direccion.max' => 'La dirección no debe exceder los 100 caracteres',
            'latitud.numeric' => 'La latitud debe ser un número válido',
            'latitud.between' => 'La latitud debe estar entre -90 y 90 grados',
            'longitud.numeric' => 'La longitud debe ser un número válido',
            'longitud.between' => 'La longitud debe estar entre -180 y 180 grados',
            'telefono.regex' => 'El teléfono debe contener solo números (9 dígitos)',
            'estado.required' => 'El estado de la sede es obligatorio',
            'estado.in' => 'El estado seleccionado no es válido',
        ];
    }

    public function attributes(): array
    {
        return [
            'nombre' => 'nombre de la sede',
            'direccion' => 'dirección',
            'latitud' => 'latitud',
            'longitud' => 'longitud',
            'telefono' => 'teléfono',
            'estado' => 'estado',
        ];
    }
}
