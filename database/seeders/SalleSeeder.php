<?php
// database/seeders/SalleSeeder.php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Création des salles...');

        // Salles prédéfinies par bâtiment et étage
        $batiments = ['A', 'B', 'C', 'D'];
        
        foreach ($batiments as $batiment) {
            for ($etage = 0; $etage <= 3; $etage++) {
                // 5 salles par étage
                for ($salle = 1; $salle <= 5; $salle++) {
                    $numero = $batiment . $etage . str_pad($salle, 2, '0', STR_PAD_LEFT);
                    
                    // Varier les capacités selon le type de salle
                    if ($salle <= 3) {
                        $capacite = 35; // Salles de cours standard
                    } elseif ($salle == 4) {
                        $capacite = 50; // Amphithéâtre
                    } else {
                        $capacite = 25; // Salle TP/TD
                    }
                    
                    Salle::create([
                        'numero' => $numero,
                        'capacite' => $capacite,
                        'etage' => $etage,
                    ]);
                }
            }
        }

        // Quelques grandes salles supplémentaires
        $grandesSalles = [
            ['numero' => 'AMPHI 1', 'capacite' => 100, 'etage' => 1],
            ['numero' => '101', 'capacite' => 120, 'etage' => 1],
            ['numero' => '202', 'capacite' => 80, 'etage' => 2],
            ['numero' => '201', 'capacite' => 30, 'etage' => 2],
            ['numero' => '301', 'capacite' => 30, 'etage' => 3],
            ['numero' => '401', 'capacite' => 25, 'etage' => 4],
            ['numero' => '502', 'capacite' => 25, 'etage' => 5],
        ];

        foreach ($grandesSalles as $salle) {
            Salle::create($salle);
        }

        $this->command->info('✅ ' . Salle::count() . ' salles créées');
    }
}