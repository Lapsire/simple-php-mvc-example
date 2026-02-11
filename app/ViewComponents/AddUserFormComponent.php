<?php

namespace App\ViewComponents;

class AddUserFormComponent extends BaseComponent
{
    public function render(): string
    {
        return $this->renderView('user_form');
    }
}

?>