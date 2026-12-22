<?php

namespace App\Security;

use App\Entity\Library;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class LibraryVoter extends Voter
{
    public const CREATE = 'LIBRARY_CREATE';
    public const VIEW = 'LIBRARY_VIEW';
    public const EDIT = 'LIBRARY_EDIT';
    public const DELETE = 'LIBRARY_DELETE';

    protected function supports(
        string $attribute,
        mixed $subject,
    ): bool {
        return in_array($attribute, [
            self::CREATE,
        ], true) && $subject instanceof Library;
    }

    protected function voteOnAttribute(
        string $attribute,
        mixed $subject,
        TokenInterface $token,
        ?Vote $vote = null,
    ): bool {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        /** @var Library $library */
        $library = $subject;

        // Création : seul un utilisateur actif peut créer.
        if (self::CREATE === $attribute) {
            return $user->isUserIsActive();
        }

        // Les autres opérations nécessitent d'être propriétaire.
        if ($library->getOwner()?->getId() !== $user->getId()) {
            return false;
        }

        return match ($attribute) {
            // Consultation autorisée même si le compte est inactif.
            self::VIEW => true,

            // Modifications réservées aux comptes actifs.
            self::EDIT, self::DELETE => $user->isUserIsActive(),

            default => false,
        };
    }
}
