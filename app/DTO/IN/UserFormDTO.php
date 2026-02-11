<?php

namespace App\DTO\IN;

class UserFormDTO
{
    public string $firstName;
    public string $lastName;
    public string $age; // String because comes from post
    public string $gender;

    public function __construct(array $data)
    {
        $this->firstName = trim($data['first_name'] ?? '');
        $this->lastName  = trim($data['last_name'] ?? '');
        $this->age       = $data['age'] ?? '';
        $this->gender    = $data['gender'] ?? '';
    }
}