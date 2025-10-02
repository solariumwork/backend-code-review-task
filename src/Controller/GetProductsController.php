<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\View\ProductsView;

final readonly class GetProductsController
{
    public function __construct(
        private ProductsView $productsView
    ) {
    }

    public function get(RequestInterface $request): ResponseInterface
    {
        $category = $request->getQueryParams()['category'] ?? null;

        return JsonResponse::create($this->productsView->toArray($category));
    }
}
