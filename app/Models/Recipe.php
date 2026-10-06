<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

/**
 * @property-read \App\Models\Account|null $account
 * @property-read mixed $id
 * @property-read array $totals
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe addHybridHas(\Illuminate\Database\Eloquent\Relations\Relation $relation, string $operator = '>=', string $count = 1, string $boolean = 'and', ?\Closure $callback = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe aggregate($function = null, $columns = [])
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe getConnection()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe insert(array $values)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe insertGetId(array $values, $sequence = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe newModelQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe newQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe query()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe raw($value = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe search(\MongoDB\Builder\Type\SearchOperatorInterface|array $operator, ?string $index = null, ?array $highlight = null, ?bool $concurrent = null, ?string $count = null, ?string $searchAfter = null, ?string $searchBefore = null, ?bool $scoreDetails = null, ?array $sort = null, ?bool $returnStoredSource = null, ?array $tracking = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe vectorSearch(string $index, string $path, ?array $queryVector = null, int $limit = 10, bool $exact = false, \MongoDB\Builder\Type\QueryInterface|array $filter = [], ?int $numCandidates = null, ?string $query = null, ?string $model = null)
 * @mixin \Eloquent
 */
class Recipe extends Model
{
    protected $connection = 'mongodb';
    protected string $collection = 'recipes';

    protected $fillable = [
        'account_id',
        'title',
        'ingredients',
    ];

    // TODO: methode gaan gebruiken
    public function getTotalsAttribute(): array
    {
        $totals = ['kcal' => 0, 'protein' => 0, 'carbs' => 0, 'fat' => 0];

        foreach ($this->ingredients ?? [] as $ingredient) {
            if (!in_array($ingredient['unit'] ?? null, ['g', 'ml'], true)) {
                continue;
            }

            $factor = ($ingredient['quantity'] ?? 0) / 100;

            foreach ($totals as $key => $value) {
                $totals[$key] += ($ingredient[$key] ?? 0) * $factor;
            }
        }

        return array_map(fn ($value) => round($value), $totals);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
