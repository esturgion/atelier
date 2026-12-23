<?php

namespace App\Tests\Unit\Service;

use App\DTO\LibraryCreateDto;
use App\Entity\Library;
use App\Entity\User;
use App\Repository\LibraryRepository;
use App\Service\LibraryService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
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

}