<?php
declare(strict_types=1);

namespace App\Http\Admin\Controller\Goods;

use App\Http\Admin\Controller\AbstractController;
use App\Http\Admin\Middleware\PermissionMiddleware;
use App\Http\Admin\Request\Goods\GoodsRequest;
use App\Http\Common\Middleware\AccessTokenMiddleware;
use App\Http\Common\Result;
use App\Service\Goods\GoodsService;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\DeleteMapping;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\Middleware;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Annotation\PutMapping;
use Mine\Access\Attribute\Permission;

#[Controller(prefix: "/goods/goods")]
#[Middleware(middleware: AccessTokenMiddleware::class, priority: 100)]
#[Middleware(middleware: PermissionMiddleware::class, priority: 99)]
final class GoodsController extends AbstractController
{
    public function __construct(
        private readonly GoodsService $goodsService,
    ) {}

    #[GetMapping(path: "page")]
    #[Permission(code: "goods:goods:page")]
    public function page(): Result
    {
        return $this->success(
            $this->goodsService->page(
                $this->getRequestData(),
            )
        );
    }

    #[GetMapping(path: "get")]
    #[Permission(code: "goods:goods:get")]
    public function get(): Result
    {
        $id = $this->request->input('id');
        return $this->success($this->goodsService->findById($id));
    }

    #[PostMapping(path: "add")]
    #[Permission(code: "goods:goods:add")]
    public function add(GoodsRequest $request): Result
    {
        return $this->success(['id' => $this->goodsService->create($request->validated())?->id]);
    }

    #[PutMapping(path: "edit")]
    #[Permission(code: "goods:goods:edit")]
    public function edit(GoodsRequest $request): Result
    {
        $id = $this->request->input('id');
        return $this->success(['success' => $this->goodsService->updateById($id, $request->validated())]);
    }

    #[DeleteMapping(path: "delete")]
    #[Permission(code: "goods:goods:delete")]
    public function delete(): Result
    {
        $ids = (array) $this->request->input('ids', []);
        $this->goodsService->deleteById($ids);
        return $this->success();
    }

    #[PutMapping(path: "changeStatus")]
    #[Permission(code: "goods:goods:changeStatus")]
    public function changeStatus(): Result
    {
        $id = $this->request->input('id');
        $status = $this->request->input('status');
        return $this->success(['success' => $this->goodsService->changeStatus($id, $status)]);
    }
}
