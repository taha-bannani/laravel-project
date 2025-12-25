<?php
// database/seeders/GroupeSeeder.php

namespace Database\Seeders;

use App\Models\Groupe;
use Illuminate\Database\Seeder;

class GroupeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Création des groupes...');

        // Groupes prédéfinis
        $groupes = [
            // Génie Informatique
            ['nom' => 'GINF 1A', 'niveau' => '1ere annee', 'nombre_etudiant' => 35],
            ['nom' => 'GINF 1B', 'niveau' => '1ere annee', 'nombre_etudiant' => 32],
            ['nom' => 'GINF 1', 'niveau' => '3eme annee', 'nombre_etudiant' => 30],
            ['nom' => 'GINF 2', 'niveau' => '3eme annee', 'nombre_etudiant' => 28],
            ['nom' => 'GINF 3', 'niveau' => '3eme annee', 'nombre_etudiant' => 25],
            
            // Génie Électrique
            ['nom' => 'GE 1A', 'niveau' => '1ere annee', 'nombre_etudiant' => 30],
            ['nom' => 'GE 2A', 'niveau' => '2eme annee', 'nombre_etudiant' => 28],
            ['nom' => 'GE 3A', 'niveau' => '3eme annee', 'nombre_etudiant' => 26],
            
            // Génie Mécanique
            ['nom' => 'GM 1A', 'niveau' => '1ere annee', 'nombre_etudiant' => 32],
            ['nom' => 'GM 2A', 'niveau' => '2eme annee', 'nombre_etudiant' => 30],
            ['nom' => 'GM 3A', 'niveau' => '3eme annee', 'nombre_etudiant' => 27],
            
            // Génie Civil
            ['nom' => 'GC 1A', 'niveau' => '1ere annee', 'nombre_etudiant' => 33],
            ['nom' => 'GC 2A', 'niveau' => '2eme annee', 'nombre_etudiant' => 31],
            ['nom' => 'GC 3A', 'niveau' => '3eme annee', 'nombre_etudiant' => 29],
            
            // Master
            ['nom' => 'Master IA 1', 'niveau' => '5eme annee', 'nombre_etudiant' => 20],
            ['nom' => 'Master IA 2', 'niveau' => '5eme annee', 'nombre_etudiant' => 18],
        ];

        foreach ($groupes as $groupe) {
            Groupe::create($groupe);
        }

        $this->command->info('✅ ' . Groupe::count() . ' groupes créés');
    }
}