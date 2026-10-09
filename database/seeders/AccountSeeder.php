<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class AccountSeeder extends Seeder
{
    /**
     * @throws FileNotFoundException
     */
    public function run(): void
    {
        // Lees de vijftien fictieve testaccounts uit het JSON-bestand.
        $path = database_path('seeders/generated/users.json');

        if (!File::exists($path)) {
            throw new RuntimeException(
                'Het bestand database/seeders/generated/users.json bestaat niet.'
            );
        }

        $users = json_decode(File::get($path), true);

        if (!is_array($users)) {
            throw new RuntimeException('Het gebruikersbestand bevat ongeldige JSON.');
        }

        foreach ($users as $userData) {
            // Maak alleen accounts aan die nog niet bestaan; bestaande accounts blijven ongewijzigd.
            Account::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'first_name' => $userData['first_name'],
                    'insertion' => $userData['insertion'] ?? null,
                    'last_name' => $userData['last_name'],
                    'date_of_birth' => $userData['date_of_birth'],
                    'prep_day' => $userData['prep_day'],
                    'username' => $userData['username'],
                    'password' => $userData['password'],
                ]
            );
        }
    }
}
