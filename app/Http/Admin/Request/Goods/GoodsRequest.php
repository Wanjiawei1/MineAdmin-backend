<?php

declare(strict_types=1);

namespace App\Http\Admin\Request\Goods;

use Hyperf\Validation\Request\FormRequest;

class GoodsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'image' => 'required|string',
            'price' => 'required|numeric',
            'status' => 'required|in:1,2',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '商品名称',
            'image' => '商品图片',
            'price' => '商品价格',
            'status' => '上架状态',
        ];
    }
}
