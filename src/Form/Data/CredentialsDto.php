<?php

namespace App\Form\Data;

use App\Validator\EmailRequirement;
use App\Validator\PasswordRequirement;


class CredentialsDto
{
    public function __construct(
        #[EmailRequirement]
        public ?string $email = null,

        #[PasswordRequirement(groups: ['password'])]
        public ?string $password = null,
    ) {
    }
}