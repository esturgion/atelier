<?php

namespace App\Tests\Unit\DTO;

use App\DTO\ProjectDto\ProjectCreateDto;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProjectCreateDtoTest extends KernelTestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        self::bootKernel();

        $this->validator = static::getContainer()
            ->get(ValidatorInterface::class);
    }
    
    public function testValidTitleDoesNotGenerateErrors(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = 'Mon projet';

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }

    public function testTitleIsRequired(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = null;

        $errors = $this->validator->validate($dto);

        self::assertCount(1, $errors);
        self::assertSame(
            'Le titre est obligatoire.',
            $errors[0]->getMessage()
        );
    }

    public function testEmptyTitleIsInvalid(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = '';

        $errors = $this->validator->validate($dto);

        self::assertCount(1, $errors);
        self::assertSame(
            'Le titre est obligatoire.',
            $errors[0]->getMessage()
        );
    }

    public function testTitleCannotExceed255Characters(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = str_repeat('a', 256);

        $errors = $this->validator->validate($dto);

        self::assertNotCount(0, $errors);
    }

    public function testDescriptionCanBeNull(): void
    {
        $dto = new ProjectCreateDto();
        $dto->title = 'Mon projet';
        $dto->description = null;

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }
}
