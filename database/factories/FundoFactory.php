<?php

namespace Database\Factories;

use App\Models\Fundo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fundo>
 */
class FundoFactory extends Factory
{
    protected $model = Fundo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $themes = [
            'Trilha em floresta',
            'Montanha ao amanhecer',
            'Estrada de terra no por do sol',
            'Pedal com riacho',
            'Ciclistas e amizade',
        ];

        return [
            'titulo' => fake()->randomElement($themes),
            'imagem_path' => 'fundos/'.fake()->unique()->slug(3).'.jpg',
            'prioridade' => fake()->numberBetween(10, 200),
            'ativo' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'ativo' => false,
        ]);
    }
}
