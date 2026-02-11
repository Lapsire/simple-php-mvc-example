<?php

namespace App\ViewComponents;

use App\Repositories\SimpleUserRepository;
use App\DTO\OUT\UserCardDTO;

class UserGridComponent extends BaseComponent
{
    private SimpleUserRepository $repo;

    public function __construct() 
    {
        $this->repo = new SimpleUserRepository();
    }

    public function render(): string
    {
        $users = $this->repo->findAll();

        $userCards = array_map(fn($u) => new UserCardDTO($u), $users);

        return $this->renderView('user_grid', ['users' => $userCards]);
    }
}

?>