<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Fornecedor>
 */
class FornecedorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => $this->faker->company,
            'email' => $this->faker->unique()->companyEmail,
            'cnpj' => $this->faker->unique()->numerify('##.###.###/####-##'),
            'ativo' => $this->faker->boolean(90), // 90% de chance de ser ativo
        ];
    }
}
