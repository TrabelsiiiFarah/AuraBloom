<?php

namespace App\Twig;

use App\Entity\Product;
use App\Service\ProductImageService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ProductImageExtension extends AbstractExtension
{
    public function __construct(private ProductImageService $productImageService)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('product_image', [$this, 'getProductImage']),
            new TwigFunction('product_has_image', [$this, 'productHasImage']),
        ];
    }

    public function getProductImage(Product $product): string
    {
        return $this->productImageService->getImageUrl($product);
    }

    public function productHasImage(Product $product): bool
    {
        return $this->productImageService->hasRealImage($product);
    }
}