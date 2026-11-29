<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Room;
use Illuminate\Support\Facades\Hash;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Kos',
            'email' => 'user@gmail.com',
            'password' => Hash::make('Kelompok5'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Calon Penghuni Kos',
            'email' => 'penghuni@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'penghuni',
            'phone' => '089876543210',
        ]);

        $rooms = [
            // Jenis 1: Balkon (Mulai 201 - 204) -> 4 Kamar
            [
                'room_number' => '201',
                'price_per_month' => 900000,
                'status' => 'available',
                'description' => 'Tipe Balkon • Lantai 2, Balkon, AC, Wifi',
                'image' => 'rooms/kamar-kiri.jpeg',
            ],
            [
                'room_number' => '202',
                'price_per_month' => 900000,
                'status' => 'available',
                'description' => 'Tipe Balkon • Lantai 2, Balkon, AC, Wifi',
                'image' => 'rooms/kamar-kiri.jpeg',
            ],
            [
                'room_number' => '203',
                'price_per_month' => 900000,
                'status' => 'occupied',
                'description' => 'Tipe Balkon • Lantai 2, Balkon, AC, Wifi',
                'image' => 'rooms/kamar-kiri.jpeg',
            ],
            [
                'room_number' => '204',
                'price_per_month' => 900000,
                'status' => 'available',
                'description' => 'Tipe Balkon • Lantai 2, Balkon, AC, Wifi',
                'image' => 'rooms/kamar-kiri.jpeg',
            ],

            // Jenis 2: Kamar Mandi Dalam (Mulai 201A - 203A) -> 3 Kamar
            [
                'room_number' => '201A',
                'price_per_month' => 850000,
                'status' => 'available',
                'description' => 'Tipe KM Dalam • Kamar Mandi Dalam, AC, Wifi',
                'image' => 'rooms/kamar-tengah.jpeg',
            ],
            [
                'room_number' => '202A',
                'price_per_month' => 850000,
                'status' => 'available',
                'description' => 'Tipe KM Dalam • Kamar Mandi Dalam, AC, Wifi',
                'image' => 'rooms/kamar-tengah.jpeg',
            ],
            [
                'room_number' => '203A',
                'price_per_month' => 850000,
                'status' => 'available',
                'description' => 'Tipe KM Dalam • Kamar Mandi Dalam, AC, Wifi',
                'image' => 'rooms/kamar-tengah.jpeg',
            ],

            // Jenis 3: Kamar Mandi Luar (Mulai 201B - 203B) -> 3 Kamar
            [
                'room_number' => '201B',
                'price_per_month' => 750000,
                'status' => 'available',
                'description' => 'Tipe KM Luar • Kamar Mandi Luar, Kasur Springbed',
                'image' => 'rooms/kamar-kanan.jpeg',
            ],
            [
                'room_number' => '202B',
                'price_per_month' => 750000,
                'status' => 'occupied',
                'description' => 'Tipe KM Luar • Kamar Mandi Luar, Kasur Springbed',
                'image' => 'rooms/kamar-kanan.jpeg',
            ],
            [
                'room_number' => '203B',
                'price_per_month' => 750000,
                'status' => 'available',
                'description' => 'Tipe KM Luar • Kamar Mandi Luar, Kasur Springbed',
                'image' => 'rooms/kamar-kanan.jpeg',
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}