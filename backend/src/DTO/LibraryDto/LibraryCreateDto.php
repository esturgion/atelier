<?php

namespace App\DTO\LibraryDto;

use Symfony\Component\Validator\Constraints as Assert;

class LibraryCreateDto
{
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(
        max: 250,
        maxMessage: 'Le nom ne peut pas dépasser 250 caractères.'
    )]
    public ?string $name = null;

    public ?string $description = null;
}
