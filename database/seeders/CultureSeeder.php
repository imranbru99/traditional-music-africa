<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lalibela'],
            [
                'title' => 'Lalibela',
                'happened_on' => 'Rock churches',
                'place' => 'Ethiopia',
                'summary' => 'Twelve rock-hewn churches. A World Heritage site and a living church.',
                'practice' => 'Dress as the church asks. A photograph of the liturgy may be refused.',
                'source' => 'UNESCO listing and church rule',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Great Zimbabwe'],
            [
                'title' => 'Great Zimbabwe',
                'happened_on' => 'Stone walls',
                'place' => 'Zimbabwe',
                'summary' => 'A medieval stone city. It is not a myth and not a modern political slogan in this desk.',
                'practice' => 'Walk the published paths.',
                'source' => 'World Heritage site',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ask before you photograph'],
            [
                'title' => 'Ask before you photograph',
                'happened_on' => 'A person, a rite',
                'place' => 'Everywhere on this desk',
                'summary' => 'A festival is not a zoo. A face, a shrine, and a child\'s dance need a yes.',
                'practice' => 'No yes, no picture.',
                'source' => 'Visitor ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A naming ceremony'],
            [
                'title' => 'A naming ceremony',
                'happened_on' => 'The eighth day or the family\'s day',
                'place' => 'Yoruba, Akan, and others',
                'summary' => 'Yoruba naming and Akan outdooring are different rites on different days.',
                'practice' => 'Store the people named on the card, not a merged script.',
                'source' => 'Family rite',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lost-wax bronze'],
            [
                'title' => 'Lost-wax bronze',
                'happened_on' => 'Benin and others',
                'place' => 'Nigeria and the wider region',
                'summary' => 'The Benin bronzes are a court art with a known history of looting in 1897.',
                'practice' => 'Say where the object is now. Do not sell a replica as a returned original.',
                'source' => 'Museum history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Three weddings, one couple'],
            [
                'title' => 'Three weddings, one couple',
                'happened_on' => 'Custom, law, and church',
                'place' => 'Many African cities',
                'summary' => 'A couple may keep a family rite, a civil signing, and a church service on different days.',
                'practice' => 'Write the day you were invited to. Do not collapse them.',
                'source' => 'Wedding custom',
            ]
        );
    }
}
