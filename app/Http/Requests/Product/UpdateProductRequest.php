<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
            'categoria_id' => 'nullable|exists:categorias,id',
            'nombre' => [
                'required',
                'string',
                'max:200',
                Rule::unique('productos')->ignore($this->product->id)
            ],
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0|max:99999999.99',
            'stock' => 'required|integer|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'activo' => 'boolean',
            'destacado' => 'sometimes|boolean',
        ];
    }
    
    public function messages(): array
    {
        return [
            'categoria_id.exists' => 'La categoría seleccionada no es válida',
            'nombre.required' => 'El nombre del producto es obligatorio',
            'nombre.max' => 'El nombre no debe exceder los 200 caracteres',
            'nombre.unique' => 'Ya existe un producto con este nombre',
            'precio.required' => 'El precio es obligatorio',
            'precio.numeric' => 'El precio debe ser un número válido',
            'precio.min' => 'El precio no puede ser negativo',
            'stock.required' => 'El stock es obligatorio',
            'stock.integer' => 'El stock debe ser un número entero',
            'stock.min' => 'El stock no puede ser negativo',
            'imagen.image' => 'El archivo debe ser una imagen',
            'imagen.mimes' => 'Formatos válidos: jpeg, png, jpg, gif',
            'imagen.max' => 'La imagen no debe pesar más de 2MB',
        ];
    }
}
