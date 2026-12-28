<?php

namespace App\Service;

use App\DTO\LibraryDto\LibraryCreateDto;
use App\DTO\LibraryDto\LibraryEditDto;
use App\Entity\Library;
use App\Entity\Project;
use App\Entity\User;
use App\Repository\LibraryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\AccessDeniedException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class LibraryService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ValidatorInterface $validator,
        private LibraryRepository $libraryRepository,
    ) {
    }

    public function create(
        LibraryCreateDto $dto,
        User $owner,
    ): Library {
        $this->validateDto($dto);
        $name = trim($dto->name);
        if ($this->libraryRepository->nameExistsForOwner(
            $name,
            $owner,
        )) {
            throw new ConflictHttpException('Vous possédez déjà une collection avec ce nom.');
        }

        $library = new Library();

        $library->setName($name);
        $library->setDescription($dto->description);
        $library->setOwner($owner);

        $this->em->persist($library);
        $this->em->flush();

        return $library;
    }

    public function edit(
        LibraryEditDto $dto,
        Library $library,
        User $owner,
    ): Library {
        $this->validateDto($dto);

        if (null !== $dto->name) {
            $name = $this->validateAndGetName(
                $dto->name,
                $owner,
                $library
            );

            $library->setName($name);
        }

        if (null !== $dto->description) {
            $library->setDescription($dto->description);
        }

        $library->setUpdatedAt(new \DateTimeImmutable());

        $this->em->flush();

        return $library;
    }

    public function addProjectToLibrary(
        User $user,
        Library $library,
        Project $project,
    ): void {
        if ($library->getOwner() !== $user
            || $project->getOwner() !== $user) {
            throw new AccessDeniedException('Vous ne pouvez pas associer ces ressources.');
        }

        if ($library->getProjects()->contains($project)) {
            throw new \DomainException('Ce projet est déjà présent dans cette collection.');
        }

        $library->addProject($project);

        $this->em->flush();
    }

    private function validateDto(object $dto): void
    {
        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            throw new ValidationFailedException($dto, $errors);
        }
    }

    private function validateAndGetName(
        string $title,
        User $owner,
        ?Library $excludeLibrary = null,
    ): string {
        $title = trim($title);

        if ('' === $title) {
            throw new BadRequestHttpException('Le nom ne peut pas être vide.');
        }

        if ($this->libraryRepository->nameExistsForOwner(
            $title,
            $owner,
            $excludeLibrary
        )) {
            throw new ConflictHttpException('Vous possédez déjà une collection avec ce nom.');
        }

        return $title;
    }
}
