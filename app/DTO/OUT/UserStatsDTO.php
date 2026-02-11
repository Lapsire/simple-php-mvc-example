<?php

namespace App\DTO\OUT;

readonly class UserStatsDTO
{
    public function __construct(
        public int $totalUsers,
        public float $averageAge
    ) {}
}

?>