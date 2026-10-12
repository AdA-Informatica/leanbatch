<?php

namespace Tests\Feature;

use App\Livewire\RecipeForm;
use App\Models\Account;
use App\Models\Recipe;
use Livewire\Livewire;
use Tests\TestCase;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Deze tests schrijven kort een recept naar de database uit DB_URI (.env.testing),
 * tearDown() verwijdert het weer.
 *
 * Voeg in deze klasse nooit RefreshDatabase of DatabaseMigrations toe,
 * want dat kan de echte database leegmaken.
 */
class RecipeFormTagsTest extends TestCase
{
    private const string BASKET_KEY = 'recipe_basket';

    private const string TEST_TITLE = 'Testrecept';

    protected function setUp(): void
    {
        parent::setUp();

        $account = Account::firstOrFail();

        assert($account instanceof Authenticatable);

        // Gebruik het bestaande account, er worden geen extra accounts aangemaakt.
        $this->actingAs($account);

        session([
            self::BASKET_KEY => [
                '123' => [
                    'code' => '123',
                    'name' => 'Kipfilet',
                    'brand' => null,
                    'image' => null,
                    'kcal' => 100,
                    'protein' => 20,
                    'carbs' => 0,
                    'fat' => 2,
                ],
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Recipe::where('title', self::TEST_TITLE)->delete();

        parent::tearDown();
    }

    public function test_tags_are_loaded_from_the_json_file(): void
    {
        Livewire::test(RecipeForm::class)
            ->assertSet('availableTags',
                [
                    "avondeten",
                    "aziatisch",
                    "glutenvrij",
                    "hollands",
                    "indiaas",
                    "italiaans",
                    "kip",
                    "lunch",
                    "mediterraan",
                    "mexicaans",
                    "nederlands",
                    "ontbijt",
                    "ovenschotel",
                    "rundvlees",
                    "soep",
                    "zoet"
                ]
            );
    }

    public function test_recipe_can_be_saved_without_existing_recipes(): void
    {
        Livewire::test(RecipeForm::class)
            ->set('title', self::TEST_TITLE)
            ->set('diet', 'vlees')
            ->set('tags', ['hollands'])
            ->set('lines.123.quantity', 200)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(
            ['vlees', 'hollands'],
            Recipe::where('title', self::TEST_TITLE)->first()->tags
        );
    }

    public function test_unknown_tag_is_rejected(): void
    {
        Livewire::test(RecipeForm::class)
            ->set('title', self::TEST_TITLE)
            ->set('diet', 'vlees')
            ->set('tags', ['bestaat-niet'])
            ->set('lines.123.quantity', 200)
            ->call('save')
            ->assertHasErrors(['tags.0']);

        $this->assertSame(0, Recipe::where('title', self::TEST_TITLE)->count());
    }
}
