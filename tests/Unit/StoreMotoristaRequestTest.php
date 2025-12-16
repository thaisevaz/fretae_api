<?php

namespace Tests\Unit;

use App\Http\Requests\StoreMotoristaRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreMotoristaRequestTest extends TestCase
{
    public function test_validacao_passa_com_dados_validos()
    {
        $dados = [
            'nome' => 'João Silva',
            'cpf' => '123.456.789-00',
            'idade' => 30,
            'sexo' => 'M',
            'data_nascimento' => '1994-01-01',
            'email' => 'joao@email.com',
            'telefone' => '11999999999',
        ];

        $request = new StoreMotoristaRequest();
        $validator = Validator::make($dados, $request->rules());

        $this->assertTrue($validator->passes());
    }

    public function test_validacao_falha_com_nome_curto()
    {
        $dados = [
            'nome' => 'Jo', // Menos de 3 caracteres
            'cpf' => '123.456.789-00',
            'idade' => 30,
            'sexo' => 'M',
            'data_nascimento' => '1994-01-01',
            'email' => 'joao@email.com',
            'telefone' => '11999999999',
        ];

        $request = new StoreMotoristaRequest();
        $validator = Validator::make($dados, $request->rules());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('nome', $validator->errors()->toArray());
    }

    public function test_validacao_falha_com_cpf_invalido()
    {
        $dados = [
            'nome' => 'João Silva',
            'cpf' => '123.456.789-abc', // Formato inválido (letras)
            'idade' => 30,
            'sexo' => 'M',
            'data_nascimento' => '1994-01-01',
            'email' => 'joao@email.com',
            'telefone' => '11999999999',
        ];

        $request = new StoreMotoristaRequest();
        $validator = Validator::make($dados, $request->rules());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('cpf', $validator->errors()->toArray());
    }
}
