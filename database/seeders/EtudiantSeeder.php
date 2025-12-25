<?php
// database/seeders/EtudiantSeeder.php

namespace Database\Seeders;

use App\Models\Etudiant;
use App\Models\Groupe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EtudiantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Création des étudiants...');

        // ============================================
        // VÉRIFICATION : S'assurer qu'il y a des groupes
        // ============================================
        if (Groupe::count() === 0) {
            $this->command->error('❌ ERREUR : Aucun groupe trouvé !');
            $this->command->error('Vous devez d\'abord exécuter GroupeSeeder.');
            $this->command->info('');
            $this->command->info('Solution : php artisan db:seed --class=GroupeSeeder');
            $this->command->info('Puis : php artisan db:seed --class=EtudiantSeeder');
            return; // Arrêter l'exécution
        }

        // Récupérer le premier groupe
        $premierGroupe = Groupe::first();

        // Étudiant de test
        Etudiant::create([
            'nom' => 'Idrissi',
            'prenom' => 'Mohamed',
            'email' => 'mohamed.idrissi@etudiant.com',
            'password' => Hash::make('password'),
            'id_groupe' => $premierGroupe->id,
        ]);

        // Autres étudiants prédéfinis
        $etudiants = [
            ['nom' => 'Alami', 'prenom' => 'Sara', 'email' => 'sara.alami@etudiant.com'],
            ['nom' => 'Bennani', 'prenom' => 'Youssef', 'email' => 'youssef.bennani@etudiant.com'],
            ['nom' => 'Tazi', 'prenom' => 'Amina', 'email' => 'amina.tazi@etudiant.com'],
            ['nom' => 'Fassi', 'prenom' => 'Mehdi', 'email' => 'mehdi.fassi@etudiant.com'],
        ];

        foreach ($etudiants as $etudiant) {
            Etudiant::create([
                'nom' => $etudiant['nom'],
                'prenom' => $etudiant['prenom'],
                'email' => $etudiant['email'],
                'password' => Hash::make('password'),
                'id_groupe' => Groupe::inRandomOrder()->first()->id,
            ]);
        }

        // Générer des étudiants aléatoires pour chaque groupe
        $groupes = Groupe::all();
        
        foreach ($groupes as $groupe) {
            // Créer entre 10 et 15 étudiants par groupe
            $nombreEtudiants = rand(10, 15);
            
            for ($i = 0; $i < $nombreEtudiants; $i++) {
                Etudiant::factory()->create([
                    'id_groupe' => $groupe->id,
                ]);
            }
        }

        $this->command->info('✅ ' . Etudiant::count() . ' étudiants créés');
    }
}