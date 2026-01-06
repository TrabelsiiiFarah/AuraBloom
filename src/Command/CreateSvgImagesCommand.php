<?php

namespace App\Command;

use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:create-svg-images',
    description: 'Crée des images SVG pour les produits',
)]
class CreateSvgImagesCommand extends Command
{
    public function __construct(
        private ProductRepository $productRepository,
        private EntityManagerInterface $entityManager,
        private string $projectDir
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $uploadsDir = $this->projectDir . '/public/uploads/products';
        
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $products = $this->productRepository->findAll();
        
        $categoryColors = [
            'Parfums' => '#4A90E2',
            'Maquillage' => '#E94B3C',
            'Soins du visage' => '#50C878',
            'Soins du corps' => '#9B59B6',
            'Cheveux' => '#F39C12',
        ];

        foreach ($products as $product) {
            if (!$product->getImage()) {
                $categoryName = $product->getCategory()?->getName() ?? 'Produit';
                $color = $categoryColors[$categoryName] ?? '#95A5A6';
                
                $filename = 'product-' . $product->getId() . '.svg';
                $filepath = $uploadsDir . '/' . $filename;
                
                $this->createSvgImage($filepath, $color, $product->getName(), $categoryName);
                $product->setImage($filename);
                $io->writeln('Image SVG créée pour: ' . $product->getName());
            }
        }

        $this->entityManager->flush();
        
        $io->success('Images SVG créées pour les produits !');

        return Command::SUCCESS;
    }

    private function createSvgImage(string $filepath, string $color, string $productName, string $category): void
    {
        $svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="300" xmlns="http://www.w3.org/2000/svg">
    <rect width="300" height="300" fill="' . $color . '"/>
    <text x="150" y="130" font-family="Arial, sans-serif" font-size="16" font-weight="bold" text-anchor="middle" fill="white">
        ' . htmlspecialchars($category) . '
    </text>
    <text x="150" y="160" font-family="Arial, sans-serif" font-size="12" text-anchor="middle" fill="white">
        ' . htmlspecialchars(substr($productName, 0, 20)) . '
    </text>
    <circle cx="150" cy="200" r="30" fill="rgba(255,255,255,0.3)"/>
    <text x="150" y="210" font-family="Arial, sans-serif" font-size="24" text-anchor="middle" fill="white">
        ✨
    </text>
</svg>';

        file_put_contents($filepath, $svg);
    }
}