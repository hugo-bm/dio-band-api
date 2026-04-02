<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Band;

class BandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $bands = [
            ['name' => 'Linkin Park', 'gender' => 'Rock'],
            ['name' => 'Metallica', 'gender' => 'Metal'],
            ['name' => 'Coldplay', 'gender' => 'Alternative'],
            ['name' => 'Imagine Dragons', 'gender' => 'Pop Rock'],
        ];

        foreach ($bands as $band) {
            Band::create($band);
        }
    }
}
