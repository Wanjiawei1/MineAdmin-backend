<?php

declare(strict_types=1);

namespace App\Repository\Goods;

use App\Model\Goods\Goods;
use App\Repository\IRepository;
use Hyperf\Collection\Arr;
use Hyperf\Database\Model\Builder;

/**
 * Class GoodsRepository.
 * @extends IRepository<Goods>
 */
final class GoodsRepository extends IRepository
{
    public function __construct(protected readonly Goods $model) {}

    /**
     * @param Builder $query
     * @param array $params
     * @return Builder
     */
    public function handleSearch(Builder $query, array $params): Builder
    {
        return $query
            ->when(Arr::get($params, 'name'), static function (Builder $query, $name) {
                $query->where('name', 'like', '%' . $name . '%');
            })
            ->when(Arr::get($params, 'status'), static function (Builder $query, $status) {
                $query->where('status', $status);
            })
            ->when(Arr::get($params, 'category_id'), static function (Builder $query, $categoryId) {
                $query->where('category_id', $categoryId);
            });
    }
}
