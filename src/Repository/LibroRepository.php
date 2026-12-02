<?php

namespace App\Repository;

use App\Entity\Libro;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Libro>
 */
class LibroRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Libro::class);
    }

    /**
     * @return Libro[]
     */
    public function buscar(string $texto): array
    {
        return $this->createQueryBuilder('l')
            ->where('l.titulo LIKE :texto OR l.autor LIKE :texto')
            ->setParameter('texto', '%' . $texto . '%')
            ->orderBy('l.titulo')
            ->getQuery()
            ->getResult();
    }
}
