<?php

namespace Database\Factories;

use App\Models\Aniversariante;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Aniversariante>
 */
class AniversarianteFactory extends Factory
{
    protected $model = Aniversariante::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'foto_path' => 'aniversariantes/'.fake()->unique()->slug(2).'.jpg',
            'dia' => fake()->numberBetween(1, 28),
            'mes' => fake()->numberBetween(1, 12),
            'mensagem_base' => fake()->optional()->sentence(),
            'ativo' => true,
        ];
    }

    public function birthdayOn(int $day, int $month): static
    {
        return $this->state(fn () => [
            'dia' => $day,
            'mes' => $month,
        ]);
    }

    public function birthdayToday(): static
    {
        return $this->birthdayOn((int) now()->day, (int) now()->month);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'ativo' => false,
        ]);
    }
}
