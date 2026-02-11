<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\SimpleUserRepository;
use App\DTO\IN\UserFormDTO;
use App\Validators\UserValidator;
use App\Models\SimpleUser;

class UserController extends Controller
{
    private SimpleUserRepository $repo;

    public function __construct($logger)
    {
        parent::__construct($logger);
        $this->repo = new SimpleUserRepository();
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/');
        }

        $input = new UserFormDTO($_POST);
        $validator = new UserValidator();
        $errors = $validator->validate($input);

        if (!empty($errors)) {
            $_SESSION['error'] = implode('<br>', $errors);
            $_SESSION['old'] = $_POST; 
            $this->redirect('/');
            return;
        }

        $user = (new SimpleUser())
            ->setFirstName($input->firstName)
            ->setLastName($input->lastName)
            ->setAge((int)$input->age)
            ->setGender($input->gender);

        $this->repo->save($user);

        $this->logger->logInfo("New User added.");

        $_SESSION['success'] = "User added with success";
        $this->redirect('/');
    }

    public function delete(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/');
        }

        $id = (int) $this->post('id');
        if ($id) {
            $this->repo->delete($id);
            $_SESSION['success'] = "User deleted.";
        } else {
            $_SESSION['error'] = "Not valid ID.";
        }

        $this->logger->logInfo("User with id :" . $id . " deleted.");
        
        $this->redirect('/');
    }
}

?>
