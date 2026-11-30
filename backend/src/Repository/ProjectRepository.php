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
    ): bool {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('LOWER(p.title) = LOWER(:title)')
            ->andWhere('p.owner = :owner')
            ->setParameter('title', $title)
            ->setParameter('owner', $owner)
            ->getQuery()
            ->getSingleScalarResult() > 0;
    }
}
