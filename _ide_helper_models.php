<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property mixed $id 1 occurrences
 * @property \Illuminate\Support\Carbon|null $created_at 1 occurrences
 * @property string|null $date_of_birth 1 occurrences
 * @property string|null $email 1 occurrences
 * @property string|null $first_name 1 occurrences
 * @property string|null $insertion 1 occurrences
 * @property string|null $last_name 1 occurrences
 * @property string|null $password 1 occurrences
 * @property string|null $prep_day 1 occurrences
 * @property \Illuminate\Support\Carbon|null $updated_at 1 occurrences
 * @property string|null $username 1 occurrences
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account addHybridHas(\Illuminate\Database\Eloquent\Relations\Relation $relation, string $operator = '>=', string $count = 1, string $boolean = 'and', ?\Closure $callback = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account aggregate($function = null, $columns = [])
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account getConnection()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account insert(array $values)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account insertGetId(array $values, $sequence = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account newModelQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account newQuery()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account query()
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account raw($value = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account search(\MongoDB\Builder\Type\SearchOperatorInterface|array $operator, ?string $index = null, ?array $highlight = null, ?bool $concurrent = null, ?string $count = null, ?string $searchAfter = null, ?string $searchBefore = null, ?bool $scoreDetails = null, ?array $sort = null, ?bool $returnStoredSource = null, ?array $tracking = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account vectorSearch(string $index, string $path, ?array $queryVector = null, int $limit = 10, bool $exact = false, \MongoDB\Builder\Type\QueryInterface|array $filter = [], ?int $numCandidates = null, ?string $query = null, ?string $model = null)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereCreatedAt($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereDateOfBirth($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereEmail($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereFirstName($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereId($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereInsertion($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereLastName($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account wherePassword($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account wherePrepDay($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereUpdatedAt($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Account whereUsername($value)
 * @mixin \Eloquent
 */
	class Account extends \Eloquent {}
}

namespace App\Models{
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
 * @property string|null $account_id 9 occurrences
 * @property \Illuminate\Support\Carbon|null $created_at 9 occurrences
 * @property string|null $ingredients 9 occurrences
 * @property string|null $title 9 occurrences
 * @property \Illuminate\Support\Carbon|null $updated_at 9 occurrences
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe whereAccountId($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe whereCreatedAt($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe whereId($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe whereIngredients($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe whereTitle($value)
 * @method static \MongoDB\Laravel\Eloquent\Builder<static>|Recipe whereUpdatedAt($value)
 */
	class Recipe extends \Eloquent {}
}

