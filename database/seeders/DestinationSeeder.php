<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Istana Siak',
                'location' => 'Siak Sri Indrapura',
                'image' => 'istana-siak.jpg',
            ],
            [
                'name' => 'Candi Muara Takus',
                'location' => 'XIII Koto Kampar',
                'image' => 'candi-muara-takus.jpg',
            ],
            [
                'name' => 'Batu Dinding',
                'location' => 'Kampar',
                'image' => 'batu-dinding.png',
            ],
            [
                'name' => 'Danau Biru',
                'location' => 'Kampar',
                'image' => 'danau-biru.jpg',
            ],
            [
                'name' => 'Taman Nasional Bukit Tiga Puluh',
                'location' => 'Indragiri Hulu',
                'image' => 'bukit-tigapuluh.jpg',
            ],
            [
                'name' => 'Pulau Jemur',
                'location' => 'Rokan Hilir',
                'image' => 'pulau-jemur.jpg',
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create($dest);
        }
    }
}
