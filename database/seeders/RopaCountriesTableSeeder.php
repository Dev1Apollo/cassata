<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RopaCountry;
use Illuminate\Support\Facades\DB;

class RopaCountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        RopaCountry::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $countries = [
            ['country_name' => 'Andorra'],
            ['country_name' => 'Argentina'],
            // Add all other countries from your SQL file
            // ...
            ['country_name' => 'Zimbabwe']
        ];

        foreach ($countries as $country) {
            RopaCountry::create($country);
        }
    }
}