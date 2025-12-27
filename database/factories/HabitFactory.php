<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Habit>
 */
class HabitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $habits = [
            'Acordar cedo',
            'Arrumar a cama',
            'Beber água ao acordar',
            'Alongamento matinal',
            'Meditar',
            'Fazer exercício físico',
            'Caminhar',
            'Tomar sol pela manhã',
            'Alimentação saudável',
            'Preparar marmita',
            'Evitar açúcar',
            'Evitar ultraprocessados',
            'Consumir frutas',
            'Consumir vegetais',
            'Tomar vitaminas',
            'Estudar programação',
            'Estudar inglês',
            'Ler livros',
            'Ler documentação técnica',
            'Praticar código diariamente',
            'Organizar tarefas do dia',
            'Planejar a semana',
            'Revisar metas',
            'Foco profundo (deep work)',
            'Backup de arquivos',
        ];

        return [
            'user_id' => User::factory(),
            'uuid'    => fake()->uuid(),
            'title'   => fake()->randomElement($habits),
        ];
    }
}
