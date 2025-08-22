<?php

declare(strict_types=1);

namespace App\Service\Goods;

use App\Repository\Goods\GoodsRepository;
use App\Service\IService;

final class GoodsService extends IService
{
    public function __construct(
        protected readonly GoodsRepository $repository,
    ) {}

    public function changeStatus(int $id, int $status): bool
    {
        return $this->repository->updateById($id, ['status' => $status]);
    }
}
