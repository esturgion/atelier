<?php

namespace App\Tests\Unit\Service;

use App\DTO\LibraryDto\LibraryCreateDto;
use App\DTO\LibraryDto\LibraryEditDto;
use App\Entity\Library;
use App\Entity\Project;
use App\Entity\User;
use App\Repository\LibraryRepository;
use App\Service\LibraryService;
use Doctrine\ORM\EntityManagerInterface;
use DomainException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\Exception\AccessDeniedException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;

class LibraryServiceTest extends TestCase
{
    /** @var ValidatorInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ValidatorInterface $validator;
    /** @var EntityManagerInterface&\PHPUnit\Framework\MockObject\MockObject */
    private EntityManagerInterface $entityManager;
    /** @var LibraryRepository&\PHPUnit\Framework\MockObject\MockObject */
    private LibraryRepository $libraryRepository;
    private LibraryService $libraryService;
    private User $user;
    private Library $library;
    private Project $project;

    protected function setUp(): void
    {
        $this->validator = $this->createMock(
            ValidatorInterface::class
        );

        $this->entityManager = $this->createMock(
            EntityManagerInterface::class
        );

          $this->libraryRepository = $this->createMock(
        LibraryRepository::class
    );

        $this->user = new User();
        $this->library = new Library();
        $this->project = new Project();

        $this->libraryService = new LibraryService(
            $this->entityManager,
            $this->validator,
            $this->libraryRepository,
        );
    }


    public function testCreateThrowsExceptionWhenDtoIsInvalid(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = null;

        $violation = new ConstraintViolation(
            'Le nom est obligatoire.',
            null,
            [],
            $dto,
            'name',
            null
        );

        $violations = new ConstraintViolationList([$violation]);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');
        
        $this->validator
        ->expects(self::once())
        ->method('validate')
        ->willReturn($violations);

        $this->expectException(ValidationFailedException::class);

        $this->libraryService->create($dto, $this->user);
    }

    public function testCreateProjectWithValidDto(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = 'Nouvelle collection';
        $dto->description = 'Une description pour la collection';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::once())
            ->method('nameExistsForOwner')
            ->with('Nouvelle collection', $this->user)
            ->willReturn(false);

        $this->entityManager
            ->expects(self::once())
            ->method('persist')
            ->with(self::isInstanceOf(Library::class));

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $library = $this->libraryService->create($dto, $this->user);

        self::assertInstanceOf(Library::class, $library);
        self::assertSame('Nouvelle collection', $library->getName());
        self::assertSame(
            'Une description pour la collection',
            $library->getDescription()
        );
        self::assertSame($this->user, $library->getOwner());
    }

    public function testCreateThrowsExceptionWhenTitleAlreadyExists(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = 'Nouvelle collection';
        $dto->description = 'Une description';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::once())
            ->method('nameExistsForOwner')
            ->with('Nouvelle collection', $this->user)
            ->willReturn(true);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);

        $this->libraryService->create($dto, $this->user);
    }

    public function testCreateThrowsExceptionWhenTitleAlreadyExistsWithDifferentCase(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = 'NOUVELLE COLLECTION';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::once())
            ->method('nameExistsForOwner')
            ->with('NOUVELLE COLLECTION', $this->user)
            ->willReturn(true);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);

        $this->libraryService->create($dto, $this->user);
    }

    public function testCreateThrowsExceptionWhenTitleAlreadyExistsWithExtraSpaces(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = '  Nouvelle collection  ';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::once())
            ->method('nameExistsForOwner')
            ->with('Nouvelle collection', $this->user)
            ->willReturn(true);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);

        $this->libraryService->create($dto, $this->user);
    }

        public function testEditLibraryWithValidDto(): void
    {
        $library = new Library();
        $library->setName('Ancien nom');
        $library->setDescription('Ancienne description');
        $library->setOwner($this->user);

        $dto = new LibraryEditDto();
        $dto->name = 'Nouveau nom';
        $dto->description = 'Nouvelle description';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::once())
            ->method('nameExistsForOwner')
            ->with('Nouveau nom', $this->user, $library)
            ->willReturn(false);

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $result = $this->libraryService->edit($dto, $library, $this->user);

        self::assertSame($library, $result);
        self::assertSame('Nouveau nom', $result->getName());
        self::assertSame('Nouvelle description', $result->getDescription());
        self::assertInstanceOf(\DateTimeImmutable::class, $result->getUpdatedAt());
    }

    public function testEditThrowsExceptionWhenNameIsEmpty(): void
    {
        $library = new Library();
        $library->setName('Collecion');
        $library->setOwner($this->user);

        $dto = new LibraryEditDto();
        $dto->name = '   ';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::never())
            ->method('nameExistsForOwner');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(BadRequestHttpException::class);

        $this->libraryService->edit($dto, $library, $this->user);
    }

    public function testEditAllowsExistingNameOfCurrentLibrary(): void
    {
        $library = new Library();
        $library->setName('Collection');
        $library->setDescription('Ancienne description');
        $library->setOwner($this->user);

        $dto = new LibraryEditDto();
        $dto->name = 'Collection';
        $dto->description = 'Nouvelle description';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->libraryRepository
            ->expects(self::once())
            ->method('nameExistsForOwner')
            ->with('Collection', $this->user, $library)
            ->willReturn(false);

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $result = $this->libraryService->edit($dto, $library, $this->user);

        self::assertSame('Collection', $result->getName());
        self::assertSame('Nouvelle description', $result->getDescription());
    }

    public function testEditThrowsExceptionWhenDtoIsInvalid(): void
    {
        $library = new Library();
        $library->setName('Collection');
        $library->setOwner($this->user);

        $dto = new LibraryEditDto();
        $dto->name = str_repeat('a', 251);

        $violation = new ConstraintViolation(
            'Le nom ne peut pas dépasser 250 caractères.',
            null,
            [],
            $dto,
            'name',
            $dto->name
        );

        $violations = new ConstraintViolationList([$violation]);

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn($violations);

        $this->libraryRepository
            ->expects(self::never())
            ->method('nameExistsForOwner');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ValidationFailedException::class);

        $this->libraryService->edit($dto, $library, $this->user);
    }

    public function testAddProjectToLibrarySuccessfully(): void
    {
        $this->library->setOwner($this->user);
        $this->project->setOwner($this->user);

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $this->libraryService->addProjectToLibrary(
            $this->user,
            $this->library,
            $this->project
        );

        $this->assertTrue(
            $this->library->getProjects()->contains($this->project)
        );
    }

    public function testAddProjectAlreadyInLibrary(): void
    {
        $this->library->setOwner($this->user);
        $this->project->setOwner($this->user);

        $this->library->addProject($this->project);

        $this->entityManager
            ->expects($this->never())
            ->method('flush');

        $this->expectException(DomainException::class);

        $this->libraryService->addProjectToLibrary(
            $this->user,
            $this->library,
            $this->project
        );
    }

    public function testAddProjectWithDifferentUsers(): void
    {
        $otherUser = new User();

        $this->library->setOwner($this->user);
        $this->project->setOwner($otherUser);

        $this->entityManager
            ->expects($this->never())
            ->method('flush');

        $this->expectException(AccessDeniedException::class);

        $this->libraryService->addProjectToLibrary(
            $this->user,
            $this->library,
            $this->project
        );
    }

}