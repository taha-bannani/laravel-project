<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Seance>
 */
class SeanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => fake()->date(),
            'heure_debut' => fake()->time(),
            'heure_fin' => fake()->time(),
            'id_module' => \App\Models\Module::factory(),
            'id_professeur' => \App\Models\Professeur::factory(),
            'id_salle' => \App\Models\Salle::factory(),
            'id_groupe' => \App\Models\Groupe::factory(),
        ];
    }
}
