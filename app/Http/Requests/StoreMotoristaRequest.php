<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMotoristaRequest extends FormRequest
{
    /**
     * Autoriza a requisição
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação
     */
    public function rules(): array
    {
        return [
            'nome' => [
                'required',
                'string',
                'min:3',
                'max:255'
            ],

            'cpf' => [
                'required',
                'string',
                'unique:motoristas,cpf',
                // 000.000.000-00 ou somente números
                'regex:/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/'
            ],

            'idade' => [
                'required',
                'integer',
                'min:18',
                'max:100'
            ],

            'sexo' => [
                'required',
                'string',
                'in:M,F,Outros'
            ],

            'data_nascimento' => [
                'required',
                'date',
                'before:today'
            ],

            'email' => [
                'required',
                'email:rfc,dns',
                'unique:motoristas,email'
            ],

            'telefone' => [
                'required',
                'string',
                'unique:motoristas,telefone',
                // (99) 99999-9999 | 99999999999
                'regex:/^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$/'
            ],
        ];
    }

    /**
     * Mensagens de erro personalizadas
     */
    public function messages(): array
    {
        return [
            'nome.required' => 'O nome é obrigatório.',
            'nome.min' => 'O nome deve ter no mínimo :min caracteres.',

            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'cpf.regex' => 'O CPF informado é inválido.',

            'idade.required' => 'A idade é obrigatória.',
            'idade.integer' => 'A idade deve ser um número inteiro.',
            'idade.min' => 'O motorista deve ter pelo menos 18 anos.',
            'idade.max' => 'A idade máxima permitida é 100 anos.',

            'sexo.required' => 'O sexo é obrigatório.',
            'sexo.in' => 'O sexo deve ser M, F ou Outros.',

            'data_nascimento.required' => 'A data de nascimento é obrigatória.',
            'data_nascimento.before' => 'A data de nascimento deve ser anterior a hoje.',

            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',

            'telefone.required' => 'O telefone é obrigatório.',
            'telefone.unique' => 'Este telefone já está cadastrado.',
            'telefone.regex' => 'O telefone informado é inválido.',
        ];
    }
}
