<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The four tools'],
            [
                'title' => 'The four tools',
                'happened_on' => 'Brush, ink, paper, stone',
                'place' => 'The brush tradition',
                'summary' => 'Grind the ink. Copy a model. One character, correctly read, is the lesson.',
                'practice' => 'Stop when the arm tires. A cramped hand teaches a bad line.',
                'source' => 'Brush practice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Copy what you can read'],
            [
                'title' => 'Copy what you can read',
                'happened_on' => 'A model sheet',
                'place' => 'Chinese or Japanese',
                'summary' => 'A tattoo character you cannot read is how this app fails.',
                'practice' => 'The lesson stores the character, the reading, and the meaning.',
                'source' => 'Practice rule',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Seal script is not regular script'],
            [
                'title' => 'Seal script is not regular script',
                'happened_on' => 'A style',
                'place' => 'The tradition',
                'summary' => 'Seal, clerical, regular, running, and cursive are different styles.',
                'practice' => 'Name the style on the sheet.',
                'source' => 'Calligraphy practice',
            ]
        );
    }
}
