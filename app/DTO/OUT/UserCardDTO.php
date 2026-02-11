<?php

namespace App\DTO\OUT;

use App\Models\SimpleUser;

readonly class UserCardDTO
{
    public int $id;
    public string $fullName;
    public int $age;
    public string $genderLabel;
    public string $cardColor;

    public function __construct(SimpleUser $user)
    {
        $this->id = $user->getId();
        $this->fullName = $user->getFirstName() . ' ' . strtoupper($user->getLastName());
        $this->age = $user->getAge();
        
        $this->genderLabel = match($user->getGender()) {
            'M' => 'Man',
            'F' => 'Woman',
            default => 'Other'
        };

        $this->cardColor = match($user->getGender()) {
            'F' => 'border-danger', // Bootstrap classes
            'M' => 'border-primary',
            default => 'border-secondary'
        };
    }
}

?>