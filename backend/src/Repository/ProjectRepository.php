<?php

namespace App\Repository;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    public function titleExistsForOwner(
        string $title,
        User $owner,
        ?Project $excludeProject = null,
    ): bool {
        $qb = $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('LOWER(p.title) = LOWER(:title)')
            ->andWhere('p.owner = :owner')
            ->setParameter('title', $title)
            ->setParameter('owner', $owner);

        if (null !== $excludeProject) {
            $qb->andWhere('p != :project')
                ->setParameter('project', $excludeProject);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }

    public function getProjectActiveOrInactiveForOwner(
        User $owner,
        bool $isActive,
    ): array {
        return $this->createQueryBuilder('p')
        ->where('p.owner = :owner')
        ->andWhere('p.isActive = :isActive')
        ->setParameter('owner', $owner)
        ->setParameter('isActive', $isActive)
        ->orderBy('p.createdAt', 'ASC')
        ->getQuery()
        ->getResult();
    }
}
