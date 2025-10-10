<?php

declare(strict_types=1);

namespace App\Validator;

use Symfony\Component\PasswordHasher\PasswordHasherInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Compound;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
final class PasswordRequirement extends Compound
{
    /**
     * @param array<string, mixed> $options
     */
    protected function getConstraints(array $options): array
    {
        return [
            new Assert\Sequentially(
                constraints: [
                    new Assert\NotBlank(),
                    new Assert\Type('string'),
                    new Assert\Length(min: 12),
                    new Assert\NotCompromisedPassword(),
                    new Assert\PasswordStrength(minScore: 4),
                ],
            ),
        ];
    }
}
