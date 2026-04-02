<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Band;
use App\Models\Song;

class SongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $songs = [
            [
                'title' => 'Numb',
                'album' => 'Meteora',
                'gender' => 'Rock',
                'track_number' => 1,
                'release_date' => '2003-03-25',
                'duration' => 185000,
                'lyrics' => 'https://example.com/numb',
                'popularity' => 5000,
                'band_name' => 'Linkin Park',
            ],
            [
                'title' => 'Enter Sandman',
                'album' => 'Metallica',
                'gender' => 'Metal',
                'track_number' => 1,
                'release_date' => '1991-08-12',
                'duration' => 331000,
                'lyrics' => 'https://example.com/sandman',
                'popularity' => 6000,
                'band_name' => 'Metallica',
            ],
        ];

        foreach ($songs as $songData) {

            $bandId = Band::where('name', $songData['band_name'])->value('id');

            unset($songData['band_name']);

            $songData['band_id'] = $bandId;

            Song::create($songData);
        }
    }
}
