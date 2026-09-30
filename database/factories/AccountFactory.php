<?php

namespace Database\Factories;

use App\Models\Account;
use Illuminate\Database\Eloquent\Factories\Factory;

class AccountFactory extends Factory
{
    protected $model = Account::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'insertion' => $this->faker->optional()->word(),
            'last_name' => $this->faker->lastName(),
            'date_of_birth' => $this->faker->date(),
            'username' => $this->faker->unique()->userName(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
        ];
    }
}
