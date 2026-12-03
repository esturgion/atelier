<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;

class DevelopmentUserProvider
{
    public function __construct(
        private UserRepository $userRepository,
    ) {
    }

    public function getUser(): User
    {
        $user = $this->userRepository->findOneBy([
            'email' => 'user@mail.com',
        ]);

        if (!$user) {
            throw new \RuntimeException('Utilisateur de développement introuvable.');
        }

        return $user;
    }
}
