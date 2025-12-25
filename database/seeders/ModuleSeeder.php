<?php
// database/seeders/ModuleSeeder.php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Professeur;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Création des modules...');

        // Modules organisés par spécialité
        $modulesProfesseurs = [
            'Informatique' => [
                'Programmation Web' => 3.0,
                'Bases de Données' => 3.5,
                'Réseaux Informatiques' => 3.0,
                'Algorithmique' => 4.0,
                'Structures de Données' => 3.5,
                'Génie Logiciel' => 3.0,
                'Intelligence Artificielle' => 4.0,
                'Sécurité Informatique' => 3.0,
            ],
            'Mathématiques' => [
                'Analyse Mathématique' => 4.0,
                'Algèbre Linéaire' => 3.5,
                'Probabilités et Statistiques' => 3.0,
                'Mathématiques Discrètes' => 3.0,
                'Analyse Numérique' => 3.5,
            ],
            'Physique' => [
                'Physique Générale' => 3.0,
                'Électromagnétisme' => 3.5,
                'Mécanique Quantique' => 4.0,
                'Thermodynamique' => 3.0,
            ],
            'Électronique' => [
                'Électronique Numérique' => 3.5,
                'Électronique Analogique' => 3.0,
                'Systèmes Embarqués' => 3.5,
                'Traitement du Signal' => 3.0,
            ],
            'Génie Civil' => [
                'Résistance des Matériaux' => 4.0,
                'Béton Armé' => 3.5,
                'Topographie' => 3.0,
                'Hydraulique' => 3.0,
            ],
            'Mécanique' => [
                'Mécanique des Fluides' => 3.5,
                'Thermique' => 3.0,
                'Construction Mécanique' => 3.5,
                'CAO/DAO' => 3.0,
            ],
            'Gestion' => [
                'Gestion de Projet' => 2.5,
                'Management' => 2.5,
                'Comptabilité Générale' => 3.0,
                'Finance d\'Entreprise' => 3.0,
            ],
            'Économie' => [
                'Microéconomie' => 3.0,
                'Macroéconomie' => 3.0,
                'Économie d\'Entreprise' => 2.5,
            ],
            'Anglais' => [
                'Anglais Technique' => 2.0,
                'Communication en Anglais' => 2.0,
                'Business English' => 2.0,
            ],
            'Chimie' => [
                'Chimie Générale' => 3.0,
                'Chimie Organique' => 3.5,
                'Chimie Analytique' => 3.0,
            ],
        ];

        foreach ($modulesProfesseurs as $specialite => $modules) {
            // Récupérer les professeurs de cette spécialité
            $professeurs = Professeur::where('specialite', $specialite)->get();
            
            if ($professeurs->isEmpty()) {
                continue;
            }

            foreach ($modules as $nomModule => $coefficient) {
                // Assigner un professeur aléatoire de la spécialité
                $professeur = $professeurs->random();
                
                Module::create([
                    'nom' => $nomModule,
                    'coefficient' => $coefficient,
                    'id_professeur' => $professeur->id,
                ]);
            }
        }

        // Ajouter quelques modules supplémentaires
        $autresModules = [
            ['nom' => 'korat l9adam', 'coefficient' => 2.0],
            ['nom' => 'korat sala', 'coefficient' => 2.5],
            ['nom' => 'Cs2', 'coefficient' => 2.5],
            ['nom' => 'Communication Professionnelle', 'coefficient' => 2.0],
            ['nom' => 'Developpement Personnel', 'coefficient' => 1.5],
        ];

        foreach ($autresModules as $module) {
            Module::create([
                'nom' => $module['nom'],
                'coefficient' => $module['coefficient'],
                'id_professeur' => Professeur::inRandomOrder()->first()->id,
            ]);
        }

        $this->command->info('✅ ' . Module::count() . ' modules crees');
    }
}