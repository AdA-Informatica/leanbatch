<?php

namespace App\Contracts;

interface TasteProfileProvider
{
    /**
     * @return array{diet: ?string, weights: array<string, float>, ignored: list<string>}
     */
    public function forAccount(string $accountId, ?array $tasteProfile = null): array;
}
