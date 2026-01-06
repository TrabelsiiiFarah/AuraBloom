<?php

namespace App\Service;

use App\Entity\Product;

class ProductImageService
{
    private string $uploadsDirectory;

    public function __construct(string $projectDir)
    {
        $this->uploadsDirectory = $projectDir . '/public/uploads/products';
    }

    public function getImageUrl(Product $product): string
    {
        if ($product->getImage() && file_exists($this->uploadsDirectory . '/' . $product->getImage())) {
            return '/uploads/products/' . $product->getImage();
        }
        
        // Retourner une image placeholder basée sur la catégorie
        return $this->getPlaceholderByCategory($product->getCategory()?->getName());
    }

    private function getPlaceholderByCategory(?string $categoryName): string
    {
        $placeholders = [
            'Parfums' => 'https://via.placeholder.com/300x300/4A90E2/FFFFFF?text=Parfum',
            'Maquillage' => 'https://via.placeholder.com/300x300/E94B3C/FFFFFF?text=Maquillage',
            'Soins du visage' => 'https://via.placeholder.com/300x300/50C878/FFFFFF?text=Soins+Visage',
            'Soins du corps' => 'https://via.placeholder.com/300x300/9B59B6/FFFFFF?text=Soins+Corps',
            'Cheveux' => 'https://via.placeholder.com/300x300/F39C12/FFFFFF?text=Cheveux',
        ];

        return $placeholders[$categoryName] ?? 'https://via.placeholder.com/300x300/95A5A6/FFFFFF?text=Produit';
    }

    public function hasRealImage(Product $product): bool
    {
        return $product->getImage() && file_exists($this->uploadsDirectory . '/' . $product->getImage());
    }
}