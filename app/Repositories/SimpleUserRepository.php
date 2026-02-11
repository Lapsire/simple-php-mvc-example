<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\SimpleUser;
use PDO;

class SimpleUserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getPdo();
    }

    public function save(SimpleUser $user): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO simple_users (first_name, last_name, age, gender) 
            VALUES (:fname, :lname, :age, :gender)
        ");
        
        $stmt->execute([
            'fname'  => $user->getFirstName(),
            'lname'  => $user->getLastName(),
            'age'    => $user->getAge(),
            'gender' => $user->getGender()
        ]);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM simple_users ORDER BY id DESC");
        $usersData = $stmt->fetchAll();

        $users = [];
        foreach ($usersData as $data) {
            $users[] = $this->hydrate($data);
        }

        return $users;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM simple_users WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM simple_users")->fetchColumn();
    }
    
    public function getAverageAge(): float
    {
        return (float) $this->pdo->query("SELECT AVG(age) FROM simple_users")->fetchColumn();
    }

    public function hydrate($data) : SimpleUser
    {
        $user = new SimpleUser();

        $user->setId($data['id'])
            ->setFirstName($data['first_name'])
            ->setLastName($data['last_name'])
            ->setAge($data['age'])
            ->setGender($data['gender']);

        return $user;
    }
}