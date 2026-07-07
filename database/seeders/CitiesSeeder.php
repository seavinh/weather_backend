<?php

namespace Database\Seeders;

use App\Models\Cities;
use Illuminate\Database\Seeder;

class CitiesSeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            // Phnom Penh
            ['name' => 'Phnom Penh', 'country' => 'Cambodia', 'lat' => 11.5564, 'lon' => 104.9282],

            // Banteay Meanchey
            ['name' => 'Serei Saophoan', 'country' => 'Cambodia', 'lat' => 13.5859, 'lon' => 102.9962],
            ['name' => 'Poipet', 'country' => 'Cambodia', 'lat' => 13.6531, 'lon' => 102.5631],

            // Battambang
            ['name' => 'Battambang', 'country' => 'Cambodia', 'lat' => 13.1023, 'lon' => 103.1983],

            // Kampong Cham
            ['name' => 'Kampong Cham', 'country' => 'Cambodia', 'lat' => 11.9942, 'lon' => 105.4636],

            // Kampong Chhnang
            ['name' => 'Kampong Chhnang', 'country' => 'Cambodia', 'lat' => 12.2500, 'lon' => 104.6833],

            // Kampong Speu
            ['name' => 'Kampong Speu', 'country' => 'Cambodia', 'lat' => 11.4575, 'lon' => 104.5000],

            // Kampong Thom
            ['name' => 'Kampong Thom', 'country' => 'Cambodia', 'lat' => 12.7108, 'lon' => 104.8881],

            // Kampot
            ['name' => 'Kampot', 'country' => 'Cambodia', 'lat' => 10.6104, 'lon' => 104.1833],

            // Kandal
            ['name' => 'Ta Khmau', 'country' => 'Cambodia', 'lat' => 11.2139, 'lon' => 104.9500],

            // Koh Kong
            ['name' => 'Koh Kong', 'country' => 'Cambodia', 'lat' => 11.6154, 'lon' => 102.9835],

            // Kratie
            ['name' => 'Kratie', 'country' => 'Cambodia', 'lat' => 12.4881, 'lon' => 106.0183],

            // Mondulkiri
            ['name' => 'Senmonorom', 'country' => 'Cambodia', 'lat' => 12.4526, 'lon' => 107.2003],

            // Preah Vihear
            ['name' => 'Preah Vihear', 'country' => 'Cambodia', 'lat' => 13.8250, 'lon' => 104.9000],

            // Prey Veng
            ['name' => 'Prey Veng', 'country' => 'Cambodia', 'lat' => 11.4833, 'lon' => 105.3250],

            // Pursat
            ['name' => 'Pursat', 'country' => 'Cambodia', 'lat' => 12.5333, 'lon' => 103.9167],

            // Ratanak Kiri
            ['name' => 'Banlung', 'country' => 'Cambodia', 'lat' => 13.7368, 'lon' => 106.9889],

            // Siem Reap
            ['name' => 'Siem Reap', 'country' => 'Cambodia', 'lat' => 13.3633, 'lon' => 103.8564],

            // Sihanoukville
            ['name' => 'Sihanoukville', 'country' => 'Cambodia', 'lat' => 10.6250, 'lon' => 103.5250],

            // Stung Treng
            ['name' => 'Stung Treng', 'country' => 'Cambodia', 'lat' => 13.5264, 'lon' => 105.9672],

            // Svay Rieng
            ['name' => 'Svay Rieng', 'country' => 'Cambodia', 'lat' => 11.0833, 'lon' => 105.7967],

            // Takéo
            ['name' => 'Ta Khmau', 'country' => 'Cambodia', 'lat' => 11.2139, 'lon' => 104.9500],
            ['name' => 'Prey Kabbas', 'country' => 'Cambodia', 'lat' => 11.1083, 'lon' => 105.0083],

            // Oddar Meanchey
            ['name' => 'Samraong', 'country' => 'Cambodia', 'lat' => 14.1833, 'lon' => 103.5167],

            // Kep
            ['name' => 'Kep', 'country' => 'Cambodia', 'lat' => 10.4833, 'lon' => 104.2833],

            // Pailin
            ['name' => 'Pailin', 'country' => 'Cambodia', 'lat' => 12.8489, 'lon' => 102.6067],

            // Tboung Khmum
            ['name' => 'Suong', 'country' => 'Cambodia', 'lat' => 11.9833, 'lon' => 105.6500],
        ];

        foreach ($cities as $city) {
            Cities::create($city);
        }
    }
}
