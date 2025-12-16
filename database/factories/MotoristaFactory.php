<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Motorista>
 */
class MotoristaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => $this->faker->name(),
            'cpf' => $this->faker->numerify('###.###.###-##'),
            'idade' => $this->faker->numberBetween(18, 60),
            'sexo' => $this->faker->randomElement(['M', 'F', 'Outros']),
            'data_nascimento' => $this->faker->date('Y-m-d', '-18 years'),
            'email' => $this->faker->unique()->safeEmail(),
            'telefone' => $this->faker->numerify('(##) #####-####'),
        ];
    }
}
