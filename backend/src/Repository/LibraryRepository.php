<?php

namespace App\Repository;

use App\Entity\Library;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Library>
 */
class LibraryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Library::class);
    }

    public function nameExistsForOwner(
        string $name,
        User $owner,
        ?Library $excludeLibrary = null,
    ): bool {
        $qb = $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->where('LOWER(l.name) = LOWER(:name)')
            ->andWhere('l.owner = :owner')
            ->setParameter('name', $name)
            ->setParameter('owner', $owner);

        if (null !== $excludeLibrary) {
            $qb->andWhere('l != :library')
                ->setParameter('library', $excludeLibrary);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }
}
