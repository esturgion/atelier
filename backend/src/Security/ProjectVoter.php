<?php

namespace App\Security;

use App\Entity\Project;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProjectVoter extends Voter
{
    public const EDIT = 'PROJECT_EDIT';
    public const ARCHIVE = 'PROJECT_ARCHIVE';

    protected function supports(
        string $attribute,
        mixed $subject,
    ): bool {
        return in_array($attribute, [
            self::EDIT,
            self::ARCHIVE,
        ], true) && $subject instanceof Project;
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

        /** @var Project $project */
        $project = $subject;

        if ($project->getOwner()->getId() !== $user->getId()) {
            return false;
        }

        if (!$user->isUserIsActive()) {
            return false;
        }

        return match ($attribute) {
            self::EDIT => $project->isActive(),
            self::ARCHIVE => true,
            default => false,
        };
    }
}
