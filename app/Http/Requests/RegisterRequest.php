<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'name' => 'required|string|max:60',
            'username' => 'required|string|max:30|unique:users',
            'email' => 'required|email|max:60|unique:users|regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,6}$/',
            'password' => ['required', 'confirmed', Password::min(8)],
            'telefono' => 'required|digits:9',
            'dni' => 'required|digits:8|unique:users'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El nombre completo es obligatorio.',
            'name.max' => 'El nombre no debe exceder los 60 caracteres.',
            
            'username.required' => 'El apodo es obligatorio.',
            'username.max' => 'El apodo no debe exceder los 30 caracteres.',
            'username.unique' => 'Este apodo ya está en uso.',
            
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.digits' => 'El teléfono debe tener exactamente 9 dígitos.',
            
            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique' => 'Este DNI ya está registrado.'
        ];
    }
}
