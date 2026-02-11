<?php

namespace App\Validators;

use App\DTO\IN\UserFormDTO;
use App\Models\SimpleUser;



class UserValidator
{
    public function validate(UserFormDTO $data): array
    {
        $errors = [];

        if (empty($data->firstName) || strlen($data->firstName) < SimpleUser::MIN_NAME_LENGHT) {
            $errors[] = "Firstname must be at least " . SimpleUser::MIN_NAME_LENGHT . " letters.";
        }

        if (empty($data->lastName) || strlen($data->lastName) < 2) {
            $errors[] = "Lastname must be at least " . SimpleUser::MIN_NAME_LENGHT . " letters.";
        }

        if (!filter_var($data->age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 120]])) {
            $errors[] = "Age must be a valid integer between 0 and 120.";
        }

        if (!in_array($data->gender, ['M', 'F', 'Other'])) {
            $errors[] = "Gender selected is invalid.";
        }

        return $errors;
    }
}