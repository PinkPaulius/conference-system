<?php

namespace Database\Seeders;

use App\Models\Conference;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ConferencesSeeder extends Seeder
{
    public function run()
    {
        Conference::create([
            'title' => 'Laravel Basics Workshop',
            'description' => 'Įvadas į Laravel karkasą pradedantiesiems. Sužinosite apie MVC architektūrą, maršrutus, kontrolerius ir Blade šablonus.',
            'speakers' => 'Jonas Jonaitis, Petras Petraitis',
            'date' => Carbon::now()->addDays(10)->format('Y-m-d'),
            'time' => '10:00',
            'address' => 'Gedimino pr. 1, Vilnius',
        ]);

        Conference::create([
            'title' => 'Advanced PHP Techniques',
            'description' => 'Pažangios PHP programavimo technikos. Mokysimės apie design patterns, SOLID principus ir clean code.',
            'speakers' => 'Ona Onaitė',
            'date' => Carbon::now()->addDays(20)->format('Y-m-d'),
            'time' => '14:00',
            'address' => 'Laisvės al. 10, Kaunas',
        ]);

        Conference::create([
            'title' => 'Web Security Fundamentals',
            'description' => 'Pagrindiniai web saugumo principai. SQL injection, XSS, CSRF atakos ir kaip nuo jų apsisaugoti.',
            'speakers' => 'Saulius Saugūnas',
            'date' => Carbon::now()->subDays(5)->format('Y-m-d'), // Past conference
            'time' => '11:00',
            'address' => 'Konstitucijos pr. 20, Vilnius',
        ]);
    }
}
