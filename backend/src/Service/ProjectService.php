<?php

namespace App\Service;

use App\DTO\ProjectCreateDto;
use App\Entity\Project;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProjectService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
    ) {
    }

    public function create(
        ProjectCreateDto $dto,
        User $owner,
    ): Project {
        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            throw new ValidationFailedException($dto, $errors);
        }

        $project = new Project();

        $project->setTitle($dto->title);
        $project->setDescription($dto->description);
        $project->setOwner($owner);

        $this->em->persist($project);
        $this->em->flush();

        return $project;
    }
}
