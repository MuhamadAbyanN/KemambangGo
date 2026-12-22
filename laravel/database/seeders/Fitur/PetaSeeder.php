<?php

namespace Database\Seeders\Fitur;

use App\Models\MapPoint;
use Illuminate\Database\Seeder;

/** FITUR 4: titik wahana dan fasilitas di peta. */
class PetaSeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            ['Loket Tiket', 'Loket Tiket', 'fasilitas', 'ticket', 'Pintu masuk · 10m', 43.6, 91.5],
            ['Bebek Air', 'Bebek Air', 'wahana', 'music', '50 m', 38.7, 85.8],
            ['Musala', 'Musala', 'fasilitas', 'pin', '180 m', 79, 31],
            ['Pusat Informasi', 'Info', 'fasilitas', 'info', '210 m', 81, 77],
            ['Area Parkir', 'Parkir', 'fasilitas', 'parking', '300 m', 17.6, 64.5],
            ['Gazebo', 'Gazebo', 'fasilitas', 'pin', '90 m', 69.5, 55.8],
            ['Plaza', 'Plaza', 'fasilitas', 'pin', '70 m', 59.7, 79.6],
            ['Gazebo', 'Gazebo', 'fasilitas', 'pin', '100 m', 31.3, 77],
            ['Parkir Mobil', 'Parkir Mobil', 'fasilitas', 'parking', null, 21.5, 33.1],
            ['Pendopo Joglo', 'Pendopo Joglo', 'fasilitas', 'pin', '150', 39.4, 58.1],
        ];

        MapPoint::query()->delete();

        foreach ($points as [$name, $label, $cat, $icon, $note, $x, $y]) {
            MapPoint::query()->create([
                'name' => $name,
                'label' => $label,
                'category' => $cat,
                'icon' => $icon,
                'note' => $note,
                'x' => $x,
                'y' => $y,
            ]);
        }
    }
}