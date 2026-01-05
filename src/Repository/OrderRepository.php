<?php

namespace App\Repository;

use App\Entity\Order;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Order>
 */
class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    public function save(Order $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Order $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.customer = :user')
            ->setParameter('user', $user)
            ->orderBy('o.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findRecentOrders(int $limit = 10): array
    {
        return $this->createQueryBuilder('o')
            ->orderBy('o.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function getOrderStats(): array
    {
        $qb = $this->createQueryBuilder('o');
        
        return [
            'total' => $qb->select('COUNT(o.id)')->getQuery()->getSingleScalarResult(),
            'totalAmount' => $qb->select('SUM(o.totalAmount)')->getQuery()->getSingleScalarResult() ?? 0,
            'pending' => $this->createQueryBuilder('o2')
                ->select('COUNT(o2.id)')
                ->where('o2.status = :status')
                ->setParameter('status', Order::STATUS_PENDING)
                ->getQuery()
                ->getSingleScalarResult()
        ];
    }
}