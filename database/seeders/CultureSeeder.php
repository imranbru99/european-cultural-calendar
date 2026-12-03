<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Burns Night'],
            [
                'title' => 'Burns Night',
                'happened_on' => '25 January',
                'place' => 'Scotland',
                'summary' => 'The supper for Robert Burns. Haggis, a poem, and a whisky toast.',
                'practice' => 'Read the Address only if someone there can carry it. Do not mock the poem.',
                'source' => 'Scottish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Carnival before Lent'],
            [
                'title' => 'Carnival before Lent',
                'happened_on' => 'The week the city publishes',
                'place' => 'Venice, Cologne, Cádiz',
                'summary' => 'Catholic Carnival is not one parade. Venice is masked. Cologne is a set of sessions. Cádiz is a song contest.',
                'practice' => 'Use the city\'s poster for the year.',
                'source' => 'City calendars',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Semana Santa'],
            [
                'title' => 'Semana Santa',
                'happened_on' => 'The week before Easter',
                'place' => 'Spain',
                'summary' => 'Brotherhoods carry floats. Seville, Málaga, and Valladolid do not keep the same timetable.',
                'practice' => 'Name the city. Silence is part of some streets.',
                'source' => 'Local brotherhood schedules',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Midsommar'],
            [
                'title' => 'Midsommar',
                'happened_on' => 'The Friday near 24 June',
                'place' => 'Sweden',
                'summary' => 'A pole, flowers, and herring. The public Friday is set each year.',
                'practice' => 'Do not import the film. The meal is potatoes and fish in many families.',
                'source' => 'Swedish custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Oktoberfest'],
            [
                'title' => 'Oktoberfest',
                'happened_on' => 'From the Saturday after 15 September',
                'place' => 'Munich',
                'summary' => 'The fair opens that Saturday and runs to the first Sunday in October. Confirm the year\'s poster before you print a ticket page.',
                'practice' => 'Dirndl and lederhosen are Bavarian festival dress, not German daily dress.',
                'source' => 'City of Munich fair dates',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'St Lucia'],
            [
                'title' => 'St Lucia',
                'happened_on' => '13 December',
                'place' => 'Sweden',
                'summary' => 'A procession of white gowns and candles, often a school event, saffron buns after.',
                'practice' => 'Candles and children\'s hair need an adult. Battery candles are what many schools now use.',
                'source' => 'Swedish custom',
            ]
        );
    }
}
