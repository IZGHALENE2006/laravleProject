<?php

namespace Database\Seeders;

use App\Models\Chambre;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@familyhotel.test'],
            [
                'name' => 'Hotel Admin',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $client = User::updateOrCreate(
            ['email' => 'client@familyhotel.test'],
            [
                'name' => 'Demo Client',
                'role' => 'client',
                'password' => Hash::make('password'),
            ]
        );

        $rooms = [
            [
                'numero' => '101',
                'type' => 'Simple',
                'prix' => 350,
                'confort' => 'Standard',
                'equipements' => ['WiFi', 'TV', 'Desk'],
                'description' => 'A calm single room for short stays and business travelers.',
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80',
                'status' => 'disponible',
            ],
            [
                'numero' => '102',
                'type' => 'Double',
                'prix' => 520,
                'confort' => 'Standard',
                'equipements' => ['WiFi', 'TV', 'Private bathroom'],
                'description' => 'A practical double room for couples or friends.',
                'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80',
                'status' => 'disponible',
            ],
            [
                'numero' => '201',
                'type' => 'Double',
                'prix' => 690,
                'confort' => 'Luxe',
                'equipements' => ['WiFi', 'Smart TV', 'Air conditioning', 'Balcony'],
                'description' => 'A bright luxury double room with extra comfort for family stays.',
                'image' => 'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?auto=format&fit=crop&w=1200&q=80',
                'status' => 'disponible',
            ],
            [
                'numero' => '301',
                'type' => 'Suite',
                'prix' => 980,
                'confort' => 'Luxe',
                'equipements' => ['WiFi', 'Smart TV', 'Mini bar', 'Living area', 'Balcony'],
                'description' => 'A spacious family suite with a separate sitting area.',
                'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80',
                'status' => 'disponible',
            ],
            [
                'numero' => '401',
                'type' => 'Suite',
                'prix' => 850,
                'confort' => 'Luxe',
                'equipements' => ['WiFi', 'TV', 'Air conditioning'],
                'description' => 'Temporarily unavailable while maintenance is completed.',
                'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1200&q=80',
                'status' => 'maintenance',
            ],
        ];

        foreach ($rooms as $room) {
            Chambre::updateOrCreate(['numero' => $room['numero']], $room);
        }

        $reservedRoom = Chambre::where('numero', '201')->firstOrFail();
        $start = now()->addDays(7)->toDateString();
        $end = now()->addDays(10)->toDateString();
        $prixTotal = (float) $reservedRoom->prix * 3;

        $reservation = Reservation::updateOrCreate(
            [
                'user_id' => $client->id,
                'chambre_id' => $reservedRoom->id,
                'date_debut' => $start,
            ],
            [
                'date_fin' => $end,
                'nombre_personnes' => 2,
                'status' => 'confirmed',
                'prix_total' => $prixTotal,
            ]
        );

        Payment::updateOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'montant' => $prixTotal,
                'method' => 'cash',
                'status' => 'paid',
                'transaction_id' => 'SIM-SEED-001',
            ]
        );
    }
}
