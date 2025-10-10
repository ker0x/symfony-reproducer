<?php

declare(strict_types=1);

namespace App\Validator;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Compound;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
final class EmailRequirement extends Compound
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
                    new Assert\Type(type: 'string'),
                    new Assert\Email(),
                ],
            ),
        ];
    }
}
