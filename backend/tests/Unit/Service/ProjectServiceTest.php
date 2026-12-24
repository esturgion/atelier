<?php

namespace App\Tests\Unit\Service;

use App\DTO\ProjectDto\ProjectCreateDto;
use App\DTO\ProjectDto\ProjectEditDto;
use App\Entity\Project;
use App\Entity\User;
use App\Repository\ProjectRepository;
use App\Service\ProjectService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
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
    /** @var ProjectRepository&\PHPUnit\Framework\MockObject\MockObject */
    private ProjectRepository $projectRepository;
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

          $this->projectRepository = $this->createMock(
        ProjectRepository::class
    );

        $this->user = new User();

        $this->projectService = new ProjectService(
            $this->entityManager,
            $this->validator,
            $this->projectRepository,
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

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::once())
            ->method('titleExistsForOwner')
            ->with('Mon projet', $this->user)
            ->willReturn(false);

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

    public function testCreateThrowsExceptionWhenTitleAlreadyExists(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = 'Mon projet';
        $dto->description = 'Une description';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::once())
            ->method('titleExistsForOwner')
            ->with('Mon projet', $this->user)
            ->willReturn(true);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);

        $this->projectService->create($dto, $this->user);
    }

    public function testCreateThrowsExceptionWhenTitleAlreadyExistsWithDifferentCase(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = 'MON PROJET';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::once())
            ->method('titleExistsForOwner')
            ->with('MON PROJET', $this->user)
            ->willReturn(true);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);

        $this->projectService->create($dto, $this->user);
    }

    public function testCreateThrowsExceptionWhenTitleAlreadyExistsWithExtraSpaces(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = '  Mon projet  ';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::once())
            ->method('titleExistsForOwner')
            ->with('Mon projet', $this->user)
            ->willReturn(true);

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);

        $this->projectService->create($dto, $this->user);
    }

    public function testEditProjectWithValidDto(): void
    {
        $project = new Project();
        $project->setTitle('Ancien titre');
        $project->setDescription('Ancienne description');
        $project->setOwner($this->user);

        $dto = new ProjectEditDto();
        $dto->title = 'Nouveau titre';
        $dto->description = 'Nouvelle description';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::once())
            ->method('titleExistsForOwner')
            ->with('Nouveau titre', $this->user, $project)
            ->willReturn(false);

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $this->entityManager
            ->expects(self::never())
            ->method('persist');

        $result = $this->projectService->edit($dto, $project, $this->user);

        self::assertSame($project, $result);
        self::assertSame('Nouveau titre', $result->getTitle());
        self::assertSame('Nouvelle description', $result->getDescription());
        self::assertInstanceOf(\DateTimeImmutable::class, $result->getUpdatedAt());
    }

    public function testEditThrowsExceptionWhenTitleIsEmpty(): void
    {
        $project = new Project();
        $project->setTitle('Mon projet');
        $project->setOwner($this->user);

        $dto = new ProjectEditDto();
        $dto->title = '   ';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::never())
            ->method('titleExistsForOwner');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(BadRequestHttpException::class);

        $this->projectService->edit($dto, $project, $this->user);
    }

    public function testEditAllowsExistingTitleOfCurrentProject(): void
    {
        $project = new Project();
        $project->setTitle('Mon projet');
        $project->setDescription('Ancienne description');
        $project->setOwner($this->user);

        $dto = new ProjectEditDto();
        $dto->title = 'Mon projet';
        $dto->description = 'Nouvelle description';

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn(new ConstraintViolationList());

        $this->projectRepository
            ->expects(self::once())
            ->method('titleExistsForOwner')
            ->with('Mon projet', $this->user, $project)
            ->willReturn(false);

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $result = $this->projectService->edit($dto, $project, $this->user);

        self::assertSame('Mon projet', $result->getTitle());
        self::assertSame('Nouvelle description', $result->getDescription());
    }

    public function testEditThrowsExceptionWhenDtoIsInvalid(): void
    {
        $project = new Project();
        $project->setTitle('Mon projet');
        $project->setOwner($this->user);

        $dto = new ProjectEditDto();
        $dto->title = str_repeat('a', 256);

        $violation = new ConstraintViolation(
            'Le titre ne peut pas dépasser 255 caractères.',
            null,
            [],
            $dto,
            'title',
            $dto->title
        );

        $violations = new ConstraintViolationList([$violation]);

        $this->validator
            ->expects(self::once())
            ->method('validate')
            ->willReturn($violations);

        $this->projectRepository
            ->expects(self::never())
            ->method('titleExistsForOwner');

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ValidationFailedException::class);

        $this->projectService->edit($dto, $project, $this->user);
    }

    public function testArchiveProjectSuccessfully(): void
    {
        $project = new Project();
        $project->setIsActive(true);

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $result = $this->projectService->archiveProject($project);

        self::assertInstanceOf(Project::class, $result);
        self::assertFalse($result->isActive());
        self::assertInstanceOf(
            \DateTimeImmutable::class,
            $result->getDeactivatedAt()
        );
    }

    public function testArchiveProjectThrowsExceptionWhenAlreadyArchived(): void
    {
        $project = new Project();
        $project->setIsActive(false);

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);
        $this->expectExceptionMessage('Le projet est déjà archivé.');

        $this->projectService->archiveProject($project);
    }

    public function testActivateProjectSuccessfully(): void
    {
        $project = new Project();
        $project->setIsActive(false);

        $this->entityManager
            ->expects(self::once())
            ->method('flush');

        $result = $this->projectService->activateProject($project);

        self::assertInstanceOf(Project::class, $result);
        self::assertTrue($result->isActive());
        self::assertNull($result->getDeactivatedAt());
    }

    public function testActivateProjectThrowsExceptionWhenAlreadyActivated(): void
    {
        $project = new Project();
        $project->setIsActive(true);

        $this->entityManager
            ->expects(self::never())
            ->method('flush');

        $this->expectException(ConflictHttpException::class);
        $this->expectExceptionMessage('Le projet est déjà actif.');

        $this->projectService->activateProject($project);
    }

}