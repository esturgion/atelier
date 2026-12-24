<?php

namespace App\Tests\Unit\DTO;

use App\DTO\LibraryDto\LibraryEditDto;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class LibraryEditDtoTest extends KernelTestCase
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
        $dto = new LibraryEditDto();
        $dto->name = 'Collection';

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }

    public function testNameCannotExceed250Characters(): void
    {
        $dto = new LibraryEditDto();
        $dto->name = str_repeat('a', 251);

        $errors = $this->validator->validate($dto);

        self::assertNotCount(0, $errors);
    }

    public function testDescriptionCanBeNull(): void
    {
        $dto = new LibraryEditDto();
        $dto->name = 'Collection';
        $dto->description = null;

        $errors = $this->validator->validate($dto);

        self::assertCount(0, $errors);
    }
}
