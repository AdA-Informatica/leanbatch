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
        // Lees de gegenereerde recepten uit het JSON-bestand.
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

        foreach ($recipes as $recipeData) {
            // Zoek het account op via het e-mailadres uit het JSON-bestand.
            $account = Account::where(
                'email',
                $recipeData['account_email']
            )->first();

            if (!$account) {
                throw new RuntimeException(
                    'Account niet gevonden: ' . $recipeData['account_email']
                );
            }

            // Zoek een bestaand recept of maak een nieuw recept aan.
            $recipe = Recipe::firstOrNew([
                'account_id' => (string) $account->getKey(),
                'title' => $recipeData['title'],
            ]);

            // Vul ingrediënten alleen bij nieuwe recepten in.
            // Zo overschrijven we geen bestaande receptgegevens.
            if (!$recipe->exists) {
                $recipe->ingredients = $recipeData['ingredients'];
            }

            // Werk de tags ook bij voor reeds bestaande seedrecepten.
            $recipe->tags = $recipeData['tags'] ?? [];

            $recipe->save();
        }
    }
}
