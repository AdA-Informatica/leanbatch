<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Recipe;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class RecipeSeeder extends Seeder
{
    /**
     * @throws FileNotFoundException
     */
    public function run(): void
    {
        // Lees de recepten uit het JSON-bestand.
        $path = database_path('seeders/generated/recipes.json');

        if (!File::exists($path)) {
            throw new RuntimeException(
                'Het bestand database/seeders/generated/recipes.json bestaat niet.'
            );
        }

        $recipes = json_decode(File::get($path), true);

        if (!is_array($recipes)) {
            throw new RuntimeException('Het receptenbestand bevat ongeldige JSON.');
        }

        // Geen model events tijdens het seeden, zodat er geen recommender-jobs worden gestart.
        Recipe::withoutEvents(function () use ($recipes) {
            foreach ($recipes as $recipeData) {
                // Zoek het account op via het e-mailadres uit het JSON-bestand.
                $account = Account::where('email', $recipeData['account_email'])->first();

                if (!$account) {
                    throw new RuntimeException(
                        'Account niet gevonden: ' . $recipeData['account_email']
                    );
                }

                // Koppel het recept aan het account en voorkom dubbele recepten.
                Recipe::firstOrCreate(
                    [
                        'account_id' => (string) $account->getKey(),
                        'title' => $recipeData['title'],
                    ],
                    [
                        'tags' => $recipeData['tags'] ?? [],
                        'ingredients' => $recipeData['ingredients'],
                    ]
                );
            }
        });
    }
}
