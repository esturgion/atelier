<?php

namespace App\Tests\Unit\DTO;

use App\DTO\LibraryDto\LibraryCreateDto;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class LibraryCreateDtoTest extends KernelTestCase
{
    private ValidatorInterface $validator;

    protected function setUp(): void
    {
        self::bootKernel();

        $this->validator = static::getContainer()
            ->get(ValidatorInterface::class);
    }
    
    public function testValidNameDoesNotGenerateErrors(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = 'Nouvelle collection';

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }

    public function testNameIsRequired(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = null;

        $errors = $this->validator->validate($dto);

        self::assertCount(1, $errors);
        self::assertSame(
            'Le nom est obligatoire.',
            $errors[0]->getMessage()
        );
    }

    public function testEmptyNameIsInvalid(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = '';

        $errors = $this->validator->validate($dto);

        self::assertCount(1, $errors);
        self::assertSame(
            'Le nom est obligatoire.',
            $errors[0]->getMessage()
        );
    }

    public function testNameCannotExceed250Characters(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = str_repeat('a', 251);

        $errors = $this->validator->validate($dto);

        self::assertNotCount(0, $errors);
    }

    public function testDescriptionCanBeNull(): void
    {
        $dto = new LibraryCreateDto();
        $dto->name = 'Nouvelle collection';
        $dto->description = null;

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }
}
