<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoria = $this->route('categoria');

        return [
            'nome' => [
                'required', 'string', 'max:60',
                Rule::unique('categorias', 'nome')
                    ->where('user_id', $this->user()->id)
                    ->ignore($categoria?->id),
            ],
            'cor' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome da categoria.',
            'nome.max' => 'O nome pode ter no máximo 60 caracteres.',
            'nome.unique' => 'Você já tem uma categoria com esse nome.',
            'cor.required' => 'Escolha uma cor.',
            'cor.regex' => 'A cor deve estar no formato #RRGGBB.',
        ];
    }
}
