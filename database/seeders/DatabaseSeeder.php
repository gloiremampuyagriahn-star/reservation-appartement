<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Apartment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@admin.com',
            'phone' => '0123456789',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
            'phone' => '0987654321',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Apartments
        $apt1 = Apartment::create([
            'title' => 'Superbe T3 Centre-ville',
            'description' => 'Un magnifique T3 en plein coeur de la ville avec vue sur le parc.',
            'price' => 120.00,
            'address' => '10 rue de la Paix, Paris',
            'rooms' => 3,
            'bathrooms' => 1,
            'stars' => 5,
            'status' => 'Libre'
        ]);

        $apt2 = Apartment::create([
            'title' => 'Studio Cosy Proche Gare',
            'description' => 'Studio équipé et rénové récemment, idéal pour voyageurs.',
            'price' => 60.00,
            'address' => '5 Avenue Carnot, Paris',
            'rooms' => 1,
            'bathrooms' => 1,
            'stars' => 4,
            'status' => 'Occupé'
        ]);
        
        $apt3 = Apartment::create([
            'title' => 'Villa avec Piscine',
            'description' => 'Parfaite pour les séjours prolongés en famille.',
            'price' => 250.00,
            'address' => '20 Chemin de la Riviera, Nice',
            'rooms' => 5,
            'bathrooms' => 3,
            'stars' => 5,
            'status' => 'Libre'
        ]);
    }
}
