<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use Cycle\ORM\EntityManager;
use Cycle\ORM\EntityManagerInterface;
use Cycle\ORM\ORMInterface;
use Cycle\ORM\Select;
use Cycle\ORM\Select\Repository;

abstract class CycleORMRepository
{
    protected readonly Repository $repository;
    
    protected readonly EntityManagerInterface $em;

    public function __construct(
        private readonly ORMInterface $orm,
        private readonly string $entity,
    ) {
        $this->repository = new Repository(new Select($this->orm, $entity));
        $this->em = new EntityManager($this->orm);
    }
}
