<?php

namespace App\Tests\Unit\DTO;

use App\DTO\ProjectDto\ProjectEditDto;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProjectEditDtoTest extends KernelTestCase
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
        $dto = new ProjectEditDto();
        $dto->title = 'Mon projet';

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }

    public function testTitleCannotExceed255Characters(): void
    {
        $dto = new ProjectEditDto();
        $dto->title = str_repeat('a', 256);

        $errors = $this->validator->validate($dto);

        self::assertNotCount(0, $errors);
    }

    public function testDescriptionCanBeNull(): void
    {
        $dto = new ProjectEditDto();
        $dto->title = 'Mon projet';
        $dto->description = null;

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }
}
