<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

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
class Account extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $table = 'accounts';

    protected $fillable = [
        'first_name',
        'insertion',
        'last_name',
        'date_of_birth',
        'prep_day',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function getFullName(): string
    {
        $parts = array_filter([
            $this->first_name,
            $this->insertion,
            $this->last_name,
        ]);

        return implode(' ', $parts);
    }

    public function getPrepDayInt(): int {
        return match (strtolower($this->prep_day)) {
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
            'sunday' => 0,
            default => -1, // Invalid prep_day
        };
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
