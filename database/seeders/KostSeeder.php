<?php

namespace Database\Seeders;

use App\Models\Kost;
use App\Models\Room;
use Illuminate\Database\Seeder;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        Kost::where('area', 'Tangerang Selatan')->delete();

        $rukita = Kost::updateOrCreate(
            ['slug' => 'rukita'],
            [
                'name' => 'Rukita',
                'area' => 'Dramaga, Bogor',
                'address' => 'Jl. Raya Dramaga No. 88, Kec. Dramaga, Kabupaten Bogor',
                'description' => 'Hunian kos modern eksklusif dengan fasilitas lengkap, Wi-Fi stabil, dan keamanan 24 jam.',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800',
            ]
        );

        Room::whereNull('kost_id')->update(['kost_id' => $rukita->id]);

        $tangerangKost = Kost::updateOrCreate(
            ['slug' => 'rukita-kunciran'],
            [
                'name' => 'Rukita Kunciran Residence',
                'area' => 'Tangerang Kota',
                'address' => 'Jl. Raya Kunciran, Tangerang Kota',
                'description' => 'Lokasi strategis dekat akses tol dan area perkantoran dengan lingkungan nyaman dan 20 unit kamar.',
                'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800',
            ]
        );

        $images = [
            'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800',
            'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800',
            'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800',
        ];

        $rooms = [];

        // 1. Jenis Kamar 1: Tipe Balkon (7 kamar: K201 - K207)
        foreach (range(1, 7) as $i) {
            $rooms[] = [
                'room_number' => 'K20' . $i,
                'price_per_month' => 1850000,
                'status' => 'available',
                'description' => 'Tipe Balkon • Lantai 2, Balkon Pribadi, AC, KM Dalam, WiFi',
                'image' => $images[0],
            ];
        }

        // 2. Jenis Kamar 2: Tipe Standard A (7 kamar: A101 - A107)
        foreach (range(1, 7) as $i) {
            $rooms[] = [
                'room_number' => 'A10' . $i,
                'price_per_month' => 1550000,
                'status' => 'available',
                'description' => 'Tipe Standard A • Lantai 1, Kasur, Lemari, AC, KM Dalam, WiFi',
                'image' => $images[1],
            ];
        }

        // 3. Jenis Kamar 3: Tipe Standard B (6 kamar: B101 - B106)
        foreach (range(1, 6) as $i) {
            $rooms[] = [
                'room_number' => 'B10' . $i,
                'price_per_month' => 1350000,
                'status' => 'available',
                'description' => 'Tipe Standard B • Lantai 1, Kasur, Lemari, AC, WiFi',
                'image' => $images[2],
            ];
        }

        foreach ($rooms as $roomData) {
            Room::updateOrCreate(
                [
                    'kost_id' => $tangerangKost->id,
                    'room_number' => $roomData['room_number'],
                ],
                [
                    'price_per_month' => $roomData['price_per_month'],
                    'status' => $roomData['status'],
                    'description' => $roomData['description'],
                    'image' => $roomData['image'],
                ]
            );
        }
    }
}