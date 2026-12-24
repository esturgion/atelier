<?php

namespace App\DTO\ProjectDto;

use Symfony\Component\Validator\Constraints as Assert;

class ProjectEditDto
{
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le titre ne peut pas dépasser 255 caractères.'
    )]
    public ?string $title = null;

    public ?string $description = null;
}
