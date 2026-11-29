<?php

namespace App\Tests\Unit\Service;

use App\Dto\ProjectCreateDto;
use App\Entity\Project;
use App\Entity\User;
use App\Service\ProjectService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;

class ProjectServiceTest extends TestCase
{
    /** @var ValidatorInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ValidatorInterface $validator;
    /** @var EntityManagerInterface&\PHPUnit\Framework\MockObject\MockObject */
    private EntityManagerInterface $entityManager;
    private ProjectService $projectService;
    private User $user;

    protected function setUp(): void
    {
        $this->validator = $this->createMock(
            ValidatorInterface::class
        );

        $this->entityManager = $this->createMock(
            EntityManagerInterface::class
        );

        $this->user = new User();

        $this->projectService = new ProjectService(
            $this->entityManager,
            $this->validator,
        );
    }


    public function testCreateThrowsExceptionWhenDtoIsInvalid(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = null;

        $violation = new ConstraintViolation(
            'Le titre est obligatoire.',
            null,
            [],
            $dto,
            'title',
            null
        );

        $violations = new ConstraintViolationList([$violation]);

        $this->validator
            ->method('validate')
            ->willReturn($violations);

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

        $this->projectService->create($dto, $this->user);
    }


    public function testCreateProjectWithValidDto(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = 'Mon projet';
        $dto->description = 'Une description de mon projet';

        $violations = new ConstraintViolationList();

        $this->validator
        ->expects(self::once())
        ->method('validate')
        ->willReturn($violations);


        $this->entityManager
            ->expects(self::once())
            ->method('persist')
            ->with(self::isInstanceOf(Project::class));


        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $project = $this->projectService->create($dto, $this->user);

        self::assertInstanceOf(Project::class, $project);

        self::assertSame('Mon projet', $project->getTitle());

        self::assertSame(
            'Une description de mon projet',
            $project->getDescription()
        );

        self::assertSame($this->user, $project->getOwner());

    }

}