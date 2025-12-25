<?php
// database/seeders/SeanceSeeder.php

namespace Database\Seeders;

use App\Models\Seance;
use App\Models\Module;
use App\Models\Professeur;
use App\Models\Groupe;
use App\Models\Salle;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SeanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Création des séances...');

        $modules = Module::all();
        $groupes = Groupe::all();
        $salles = Salle::all();

        // Créneaux horaires standards
        $creneaux = [
            ['08:00', '09:30'],
            ['09:45', '11:15'],
            ['11:30', '13:00'],
            ['14:00', '15:30'],
            ['15:45', '17:15'],
            ['17:30', '19:00'],
        ];

        // Jours de la semaine (Lundi à Samedi)
        $joursParSemaine = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        // Planifier pour les 4 prochaines semaines
        $dateDebut = Carbon::now()->startOfWeek();
        $nombreSemaines = 4;

        $seancesCreees = 0;
        $tentatives = 0;
        $maxTentatives = 1000; // Limiter pour éviter les boucles infinies

        // Pour chaque groupe, créer des séances
        foreach ($groupes as $groupe) {
            // Sélectionner 8-12 modules aléatoires pour ce groupe
            $modulesGroupe = $modules->random(min(rand(8, 12), $modules->count()));

            foreach ($modulesGroupe as $module) {
                $professeur = $module->professeur;

                // Créer 1-3 séances par module pour ce groupe sur les 4 semaines
                $nombreSeances = rand(1, 3);

                for ($i = 0; $i < $nombreSeances; $i++) {
                    if ($tentatives >= $maxTentatives) {
                        break 3; // Sortir de toutes les boucles
                    }

                    $tentatives++;

                    // Choisir une semaine aléatoire
                    $semaine = rand(0, $nombreSemaines - 1);
                    $dateSeance = $dateDebut->copy()->addWeeks($semaine);

                    // Choisir un jour aléatoire
                    $jourIndex = array_rand($joursParSemaine);
                    $dateSeance = $dateSeance->copy()->modify($joursParSemaine[$jourIndex]);

                    // Choisir un créneau aléatoire
                    $creneau = $creneaux[array_rand($creneaux)];

                    // Choisir une salle aléatoire avec capacité suffisante
                    $sallesDisponibles = $salles->where('capacite', '>=', $groupe->nombre_etudiant);
                    if ($sallesDisponibles->isEmpty()) {
                        continue;
                    }
                    $salle = $sallesDisponibles->random();

                    // Vérifier les conflits
                    $conflit = Seance::where('jour', $dateSeance->format('Y-m-d'))
                        ->where(function ($query) use ($creneau) {
                            $query->whereBetween('heure_debut', [$creneau[0], $creneau[1]])
                                  ->orWhereBetween('heure_fin', [$creneau[0], $creneau[1]])
                                  ->orWhere(function ($q) use ($creneau) {
                                      $q->where('heure_debut', '<=', $creneau[0])
                                        ->where('heure_fin', '>=', $creneau[1]);
                                  });
                        })
                        ->where(function ($query) use ($salle, $professeur, $groupe) {
                            $query->where('id_salle', $salle->id)
                                  ->orWhere('id_professeur', $professeur->id)
                                  ->orWhere('id_groupe', $groupe->id);
                        })
                        ->exists();

                    if (!$conflit) {
                        Seance::create([
                            'jour' => $dateSeance->format('Y-m-d'),
                            'heure_debut' => $creneau[0],
                            'heure_fin' => $creneau[1],
                            'id_module' => $module->id,
                            'id_professeur' => $professeur->id,
                            'id_groupe' => $groupe->id,
                            'id_salle' => $salle->id,
                        ]);

                        $seancesCreees++;
                    }
                }
            }
        }

        $this->command->info('✅ ' . $seancesCreees . ' séances créées (sur ' . $tentatives . ' tentatives)');
    }
}