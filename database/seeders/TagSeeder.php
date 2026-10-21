<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class TagSeeder extends Seeder
{
    /**
     * @throws FileNotFoundException
     */
    public function run(): void
    {
        // Lees de standaardtags uit het JSON-bestand.
        $path = database_path('seeders/generated/recipe-tags.json');

        if (!File::exists($path)) {
            throw new RuntimeException(
                'Het bestand database/seeders/generated/recipe-tags.json bestaat niet.'
            );
        }

        $tags = json_decode(File::get($path), true);

        if (!is_array($tags)) {
            throw new RuntimeException('Het tagsbestand bevat ongeldige JSON.');
        }

        // Tags die gebruikers zelf hebben toegevoegd blijven bestaan.
        // FirstOrCreate voorkomt dubbele tags als de seeder opnieuw draait.
        foreach ($tags as $name) {
            if (is_string($name) && trim($name) !== '') {
                Tag::firstOrCreate(['name' => mb_strtolower(trim($name))]);
            }
        }
    }
}
