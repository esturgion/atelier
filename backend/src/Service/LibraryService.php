<?php

namespace App\Service;

use App\DTO\LibraryCreateDto;
use App\Entity\Library;
use App\Entity\User;
use App\Repository\LibraryRepository;
use Doctrine\ORM\EntityManagerInterface;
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

    private function validateDto(object $dto): void
    {
        $errors = $this->validator->validate($dto);

        if (count($errors) > 0) {
            throw new ValidationFailedException($dto, $errors);
        }
    }
}
