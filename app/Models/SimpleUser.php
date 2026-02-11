<?php

namespace App\Models;

class SimpleUser
{
    public const MIN_NAME_LENGHT = 2;

    private ?int $id = null;
    private string $firstName;
    private string $lastName;
    private int $age;
    private string $gender;

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getFirstName(): string { return $this->firstName; }
    public function getLastName(): string { return $this->lastName; }
    public function getAge(): int { return $this->age; }
    public function getGender(): string { return $this->gender; }

    // Setter chaining (Fluent Interface)
    public function setId(int $id): self 
    { 
        $this->id = $id; 
        return $this; 
    }

    public function setFirstName(string $firstName): self 
    { 
        $this->firstName = $firstName; 
        return $this; 
    }

    public function setLastName(string $lastName): self 
    { 
        $this->lastName = $lastName; 
        return $this; 
    }

    public function setAge(int $age): self 
    { 
        $this->age = $age; 
        return $this; 
    }

    public function setGender(string $gender): self 
    { 
        $this->gender = $gender; 
        return $this; 
    }
}