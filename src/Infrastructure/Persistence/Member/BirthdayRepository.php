<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Member;

use App\Domain\DomainException\DuplicateException;
use App\Domain\Member\BirthdayRepositoryInterface;
use App\Domain\Member\Entities\Birthday;
use App\Infrastructure\Persistence\CycleORMRepository;
use Cycle\Database\Injection\Fragment;
use Cycle\ORM\ORMInterface;
use DateTimeImmutable;
use Override;

final class BirthdayRepository extends CycleORMRepository implements BirthdayRepositoryInterface
{
    public function __construct(
        ORMInterface $orm,
    ) {
        parent::__construct($orm, Birthday::class);
    }

    #[Override]
    public function getTodays(): array
    {
        $today = new DateTimeImmutable();
        $month = (int) $today->format('n');
        $day = (int) $today->format('j');

        $birthdays = $this->repository
            ->select()
            ->where(new Fragment('EXTRACT(MONTH FROM date_of_birth)'), $month)
            ->where(new Fragment('EXTRACT(DAY FROM date_of_birth)'), $day)
            ->fetchAll();

        return $birthdays;
    }

    #[Override]
    public function create(Birthday $birthday): void
    {
        try {
            $this->em->persist($birthday);
            $this->em->run();
        } catch (\Throwable $th) {
            throw new DuplicateException;
        }
    }
}
