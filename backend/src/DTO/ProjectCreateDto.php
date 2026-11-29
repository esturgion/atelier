<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class ProjectCreateDto
{
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(max: 255)]
    public ?string $title = null;

    public ?string $description = null;
}
