<?php
// database/seeders/ProfesseurSeeder.php

namespace Database\Seeders;

use App\Models\Professeur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProfesseurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Création des professeurs...');

        // Professeurs prédéfinis avec des spécialités spécifiques
        $professeurs = [
            [
                'nom' => 'Amine',
                'prenom' => 'zegandri',
                'email' => 'zegandriamine@prof.com',
                'password' => Hash::make('password'),
                'specialite' => 'Informatique',
            ],
            [
                'nom' => 'toto',
                'prenom' => 'elgrande',
                'email' => 'totoelgrande@prof.com',
                'password' => Hash::make('password'),
                'specialite' => 'Mathématiques',
            ],
            [
                'nom' => '7liwa',
                'prenom' => 'wldFatima',
                'email' => '7liwawldFatima@prof.com',
                'password' => Hash::make('password'),
                'specialite' => 'Physique',
            ],
            [
                'nom' => 'don',
                'prenom' => 'big',
                'email' => 'donbig@prof.com',
                'password' => Hash::make('password'),
                'specialite' => 'Génie Civil',
            ],
            [
                'nom' => 'nachahibi',
                'prenom' => 'rayan',
                'email' => 'nachahibirayan@prof.com',
                'password' => Hash::make('password'),
                'specialite' => 'France',
            ]];

        foreach ($professeurs as $prof) {
            Professeur::create($prof);
        }

        // Générer des professeurs supplémentaires avec la factory
        Professeur::factory(10)->create();

        $this->command->info('✅ ' . Professeur::count() . ' professeurs créés');
    }
}