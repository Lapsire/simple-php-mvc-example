<?php

namespace App\Controllers;

use App\Core\Controller;
use App\ViewComponents\StatsComponent;
use App\ViewComponents\AddUserFormComponent;
use App\ViewComponents\UserGridComponent;

class DashboardController extends Controller
{

    public function index(): void
    { 
        $this->render('dashboard/index', [
            'statsWidget' => (new StatsComponent())->render(),
            'formWidget'  => (new AddUserFormComponent())->render(),
            'gridWidget'  => (new UserGridComponent())->render()
        ]);
    }
}

?>