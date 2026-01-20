<?php

namespace App\Models;

class Formateur extends User
{
    public function __construct(
        string $id,
        string $firstname,
        string $lastname,
        string $email,
        string $password
    ) {
        parent::__construct(
            $id,
            $firstname,
            $lastname,
            $email,
            $password,
            'formateur'
        );
    }

}
