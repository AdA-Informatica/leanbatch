<?php

namespace Tests\Unit;

use Illuminate\Support\Collection;
use App\Contracts\TasteProfileProvider;
use App\Services\PrepScoreService;
use App\Services\Recommendation\IngredientTagModelService;
use App\Services\Recommendation\OwnRecipeStats;
use Mockery;
use Tests\TestCase;

class PrepScoreServiceTest extends TestCase
{
    private function service(array $profiles, array $stats = [], array $affinities = []): PrepScoreService
    {
        $provider = Mockery::mock(TasteProfileProvider::class);
        $provider->shouldReceive('forAccount')->andReturnUsing(
            fn (string $id): array => $profiles[$id] + ['ignored' => []]
        );

        $tagModel = Mockery::mock(IngredientTagModelService::class);
        $tagModel->shouldReceive('affinities')->andReturn($affinities);

        $ownStats = Mockery::mock(OwnRecipeStats::class);
        $ownStats->shouldReceive('forAccount')->andReturnUsing(
            fn (string $id): array => $stats[$id] ?? ['usage' => [], 'tagShares' => []]
        );

        return new PrepScoreService($provider, $tagModel, $ownStats);
    }

    private function item(string $name, array $analysis = []): array
    {
        return [
            'code' => '1', 'name' => $name, 'brand' => 'X', 'category' => 'x', 'image' => 'x',
            'kcal' => 100, 'protein' => 1, 'carbs' => 1, 'fat' => 1,
            'nutriscore' => 'a', 'nova' => 1, 'labels' => [], 'analysis' => $analysis,
        ];
    }

    private function taste(Collection $ranked): array
    {
        return $ranked->first()['prep_score_parts'][1];
    }

    public function test_diet_conflict_gives_zero_taste_points(): void
    {
        $service = $this->service(['a' => ['diet' => 'vegetarisch', 'weights' => []]]);

        $part = $this->taste($service->rank(collect([$this->item('Kipfilet', ['en:non-vegetarian'])]), 'kip', 'a'));

        $this->assertSame('0', $part['points']);
        $this->assertStringContainsString('dieet', $part['reason']);
    }

    public function test_missing_data_gives_neutral_taste_score(): void
    {
        $service = $this->service(['a' => ['diet' => null, 'weights' => []]]);

        $part = $this->taste($service->rank(collect([$this->item('Pasta')]), 'pasta', 'a'));

        $this->assertSame('12,5', $part['points']);
        $this->assertStringContainsString('neutrale', $part['reason']);
    }

    public function test_other_user_gets_other_score(): void
    {
        $service = $this->service(
            ['a' => ['diet' => null, 'weights' => []], 'b' => ['diet' => null, 'weights' => []]],
            ['a' => ['usage' => [], 'tagShares' => ['pasta' => 0.5]]],
        );
        $items = collect([$this->item('Penne pasta')]);

        $a = $service->rank($items, 'penne', 'a')->first()['prep_score'];
        $b = $service->rank($items, 'penne', 'b')->first()['prep_score'];

        $this->assertGreaterThan($b, $a);
    }

    public function test_falls_back_to_keywords_without_model(): void
    {
        $service = $this->service(
            ['a' => ['diet' => null, 'weights' => []]],
            ['a' => ['usage' => [], 'tagShares' => ['pasta' => 0.4]]],
        );

        $part = $this->taste($service->rank(collect([$this->item('Penne pasta')]), 'penne', 'a'));

        $this->assertSame('Raakt je voorkeur voor pasta', $part['reason']);
    }

    public function test_diet_tags_do_not_count_as_taste(): void
    {
        $service = $this->service(
            ['a' => ['diet' => null, 'weights' => ['tag:vegan' => 1.0]]],
            ['a' => ['usage' => [], 'tagShares' => ['vegetarisch' => 1.0]]],
        );

        $part = $this->taste($service->rank(collect([$this->item('Vegan mix')]), 'mix', 'a'));

        $this->assertStringContainsString('neutrale', $part['reason']);
    }

    public function test_strong_model_affinity_raises_taste_and_explains_it(): void
    {
        $service = $this->service(
            ['a' => ['diet' => null, 'weights' => []]],
            ['a' => ['usage' => [], 'tagShares' => ['italiaans' => 0.5]]],
            ['1' => ['tag' => 'italiaans', 'score' => 0.4]],
        );

        $part = $this->taste($service->rank(collect([$this->item('Penne')]), 'penne', 'a'));

        $this->assertSame('14', $part['points']);
        $this->assertStringContainsString("tag 'italiaans'", $part['reason']);
    }

    public function test_weak_model_affinity_adds_points_without_explanation(): void
    {
        $service = $this->service(
            ['a' => ['diet' => null, 'weights' => []]],
            ['a' => ['usage' => [], 'tagShares' => ['italiaans' => 0.5]]],
            ['1' => ['tag' => 'italiaans', 'score' => 0.08]],
        );

        $part = $this->taste($service->rank(collect([$this->item('Penne')]), 'penne', 'a'));

        $this->assertSame('12,8', $part['points']);
        $this->assertSame('Geen directe match met je voorkeuren', $part['reason']);
    }
}
