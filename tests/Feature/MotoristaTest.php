<?php

namespace Tests\Feature;

use App\Models\Motorista;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MotoristaTest extends TestCase
{
    use RefreshDatabase; // Limpa DB entre testes

    public function test_listar_motoristas()
    {
        // Criar dados de teste
        Motorista::factory()->count(3)->create();

        $response = $this->getJson('/api/motoristas');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    public function test_criar_motorista_com_dados_validos()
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

        $response = $this->postJson('/api/motoristas', $dados);

        $response->assertStatus(201)
                 ->assertJsonFragment(['message' => 'Motorista cadastrado com sucesso.']);

        $this->assertDatabaseHas('motoristas', ['email' => 'joao@email.com']);
    }

    public function test_criar_motorista_com_dados_invalidos()
    {
        $dados = [
            'nome' => '', // Inválido
            'cpf' => '123.456.789-00',
            'idade' => 15, // Menor que 18
            'sexo' => 'M',
            'data_nascimento' => '1994-01-01',
            'email' => 'email-invalido',
            'telefone' => '11999999999',
        ];

        $response = $this->postJson('/api/motoristas', $dados);

        $response->assertStatus(422) // Unprocessable Entity
                 ->assertJsonValidationErrors(['nome', 'idade', 'email']);
    }

    public function test_atualizar_motorista()
    {
        $motorista = Motorista::factory()->create();

        $dados = ['nome' => 'João Atualizado'];

        $response = $this->putJson("/api/motoristas/{$motorista->id}", $dados);

        $response->assertStatus(200)
                 ->assertJsonFragment(['message' => 'Motorista atualizado com sucesso.']);

        $this->assertDatabaseHas('motoristas', ['nome' => 'João Atualizado']);
    }

    public function test_deletar_motorista()
    {
        $motorista = Motorista::factory()->create();

        $response = $this->deleteJson("/api/motoristas/{$motorista->id}");

        $response->assertStatus(204); // No Content

        $this->assertDatabaseMissing('motoristas', ['id' => $motorista->id]);
    }
}
