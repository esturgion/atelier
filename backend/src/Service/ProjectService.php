<?php

namespace App\Service;

use App\DTO\ProjectDto\ProjectCreateDto;
use App\DTO\ProjectDto\ProjectEditDto;
use App\Entity\Project;
use App\Entity\User;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProjectService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private ProjectRepository $projectRepository,
    ) {
    }

    public function create(
        ProjectCreateDto $dto,
        User $owner,
    ): Project {
        $this->validateDto($dto);

        $title = $this->validateAndGetTitle(
            $dto->title,
            $owner
        );

        $project = new Project();

        $project->setTitle($title);
        $project->setDescription($dto->description);
        $project->setOwner($owner);

        $this->em->persist($project);
        $this->em->flush();

        return $project;
    }

    public function getProjects(User $owner, bool $isActive): array
    {
        $projects = $this->projectRepository->getProjectActiveOrInactiveForOwner($owner, $isActive);

        return $projects;
    }

    public function edit(
        ProjectEditDto $dto,
        Project $project,
        User $owner,
    ): Project {
        $this->validateDto($dto);

        if (null !== $dto->title) {
            $title = $this->validateAndGetTitle(
                $dto->title,
                $owner,
                $project
            );

            $project->setTitle($title);
        }

        if (null !== $dto->description) {
            $project->setDescription($dto->description);
        }

        $project->setUpdatedAt(new \DateTimeImmutable());

        $this->em->flush();

        return $project;
    }

    public function archiveProject(Project $project): Project
    {
        if (!$project->isActive()) {
            throw new ConflictHttpException('Le projet est déjà archivé.');
        }

        $project->setIsActive(false);
        $project->setDeactivatedAt(new \DateTimeImmutable());

        $this->em->flush();

        return $project;
    }

    public function activateProject(Project $project): Project
    {
        if ($project->isActive()) {
            throw new ConflictHttpException('Le projet est déjà actif.');
        }

        $project->setIsActive(true);
        $project->setDeactivatedAt(null);

        $this->em->flush();

        return $project;
    }

    private function validateDto(object $dto): void
    {
        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            throw new ValidationFailedException($dto, $errors);
        }
    }

    private function validateAndGetTitle(
        string $title,
        User $owner,
        ?Project $excludeProject = null,
    ): string {
        $title = trim($title);

        if ('' === $title) {
            throw new BadRequestHttpException('Le titre ne peut pas être vide.');
        }

        if ($this->projectRepository->titleExistsForOwner(
            $title,
            $owner,
            $excludeProject
        )) {
            throw new ConflictHttpException('Vous possédez déjà un projet avec ce titre.');
        }

        return $title;
    }
}
