<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    private const int COUNT = 15;

    public function run(): void
    {
        // Verwijder eerdere testaccounts; andere accounts blijven staan.
        Account::where('email', 'like', '%.test@example.com')->delete();

        // Vaste e-mailadressen, zodat recipes.json de accounts kan terugvinden.
        Account::factory()
            ->count(self::COUNT)
            ->sequence(fn (Sequence $sequence) => [
                'email' => 'account' . ($sequence->index + 1) . '.test@example.com',
            ])
            ->create();
    }
}
