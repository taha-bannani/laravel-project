<?php
// database/seeders/AdministrateurSeeder.php

namespace Database\Seeders;

use App\Models\Administrateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministrateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info(' Creation des administrateurs...');

        
        Administrateur::create([
            'nom' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        
        Administrateur::create([
            'nom' => 'Bennani',
            'email' => 'bennani.admin@school.ma',
            'password' => Hash::make('password'),
        ]);

        Administrateur::create([
            'nom' => 'Elaamrani',
            'email' => 'elaamrani.admin@school.ma',
            'password' => Hash::make('password'),
        ]);

        
        Administrateur::factory(2)->create();

        $this->command->info('✅ ' . Administrateur::count() . ' administrateurs créés');
    }
}