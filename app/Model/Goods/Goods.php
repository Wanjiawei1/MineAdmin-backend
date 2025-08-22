<?php

declare(strict_types=1);

namespace App\Model\Goods;

use Carbon\Carbon;
use Hyperf\DbConnection\Model\Model;

/**
 * @property int $id 商品ID，主键
 * @property string $name 商品名称
 * @property int $category_id 分类ID
 * @property int $status 状态 (1已上架 2未上架)
 * @property string $price 价格
 * @property int $stock 库存
 * @property string $image 商品图片
 * @property Carbon $created_at 创建时间
 * @property Carbon $updated_at 更新时间
 */
final class Goods extends Model
{
    /**
     * The table associated with the model.
     */
    protected ?string $table = 'goods';

    /**
     * The attributes that are mass assignable.
     */
    protected array $fillable = ['id', 'name', 'category_id', 'status', 'price', 'stock', 'image', 'created_at', 'updated_at'];

    /**
     * The attributes that should be cast to native types.
     */
    protected array $casts = [
        'id' => 'integer',
        'category_id' => 'integer',
        'status' => 'integer',
        'stock' => 'integer',
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
