<?php

namespace App\ViewComponents;

use App\Repositories\SimpleUserRepository;
use App\DTO\OUT\UserStatsDTO;

class StatsComponent extends BaseComponent
{
    private SimpleUserRepository $repo;

    public function __construct()
    {
        $this->repo = new SimpleUserRepository();
    }

    public function render(): string
    {
        $stats = new UserStatsDTO(
            $this->repo->countAll(),
            $this->repo->getAverageAge()
        );

        return $this->renderView('stats_widget', ['stats' => $stats]);
    }
}

?>