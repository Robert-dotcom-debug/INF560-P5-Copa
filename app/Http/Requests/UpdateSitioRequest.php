<?php

namespace App\Http\Requests;

use App\Models\Sitio;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSitioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:120'],
            'url' => ['required', 'url', 'max:255'],
            'categoria' => ['required', 'string', Rule::in(Sitio::CATEGORIAS)],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'destacado' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.min' => 'El título debe tener al menos 3 caracteres.',
            'titulo.max' => 'El título no debe superar los 120 caracteres.',
            'url.required' => 'La URL es obligatoria.',
            'url.url' => 'Debe ingresar una URL válida.',
            'url.max' => 'La URL no debe superar los 255 caracteres.',
            'categoria.required' => 'La categoría es obligatoria.',
            'categoria.in' => 'La categoría seleccionada no es válida.',
            'descripcion.max' => 'La descripción no debe superar los 500 caracteres.',
        ];
    }
}