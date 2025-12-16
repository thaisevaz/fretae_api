<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMotoristaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $motoristaId = $this->route('motorista');

        return [
            'nome' => [
                'sometimes',
                'string',
                'min:3',
                'max:255'
            ],

            'cpf' => [
                'sometimes',
                'string',
                Rule::unique('motoristas', 'cpf')->ignore($motoristaId),
                'regex:/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/'
            ],

            'idade' => [
                'sometimes',
                'integer',
                'min:18',
                'max:100'
            ],

            'sexo' => [
                'sometimes',
                'string',
                'in:M,F,Outros'
            ],

            'data_nascimento' => [
                'sometimes',
                'date',
                'before:today'
            ],

            'email' => [
                'sometimes',
                'email:rfc,dns',
                Rule::unique('motoristas', 'email')->ignore($motoristaId),
            ],

            'telefone' => [
                'sometimes',
                'string',
                Rule::unique('motoristas', 'telefone')->ignore($motoristaId),
                'regex:/^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$/'
            ],
        ];
    }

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
