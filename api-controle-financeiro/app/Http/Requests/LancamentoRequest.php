<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LancamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'max:120'],
            'valor' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'tipo' => ['required', Rule::in(['receita', 'despesa'])],
            'data' => ['required', 'date'],
            'observacao' => ['nullable', 'string', 'max:500'],
            'categoria_id' => [
                'nullable',
                Rule::exists('categorias', 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'Informe a descrição do lançamento.',
            'descricao.max' => 'A descrição pode ter no máximo 120 caracteres.',
            'valor.required' => 'Informe o valor.',
            'valor.numeric' => 'O valor deve ser um número.',
            'valor.min' => 'O valor deve ser maior que zero.',
            'valor.max' => 'O valor informado é muito alto.',
            'tipo.required' => 'Escolha se é receita ou despesa.',
            'tipo.in' => 'Tipo inválido.',
            'data.required' => 'Informe a data.',
            'data.date' => 'Informe uma data válida.',
            'observacao.max' => 'A observação pode ter no máximo 500 caracteres.',
            'categoria_id.exists' => 'Categoria não encontrada.',
        ];
    }
}
