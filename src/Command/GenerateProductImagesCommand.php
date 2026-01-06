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
    name: 'app:generate-product-images',
    description: 'Génère des images pour les produits sans image',
)]
class GenerateProductImagesCommand extends Command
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
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }

        $products = $this->productRepository->findAll();
        
        $imageMapping = [
            'Parfums' => [
                'color' => '4A90E2',
                'text' => 'Parfum'
            ],
            'Maquillage' => [
                'color' => 'E94B3C',
                'text' => 'Maquillage'
            ],
            'Soins du visage' => [
                'color' => '50C878',
                'text' => 'Soins'
            ],
            'Soins du corps' => [
                'color' => '9B59B6',
                'text' => 'Corps'
            ],
            'Cheveux' => [
                'color' => 'F39C12',
                'text' => 'Cheveux'
            ],
        ];

        foreach ($products as $product) {
            if (!$product->getImage()) {
                $categoryName = $product->getCategory()?->getName() ?? 'Produit';
                $mapping = $imageMapping[$categoryName] ?? ['color' => '95A5A6', 'text' => 'Produit'];
                
                // Générer un nom de fichier unique
                $filename = 'product-' . $product->getId() . '.png';
                $filepath = $uploadsDir . '/' . $filename;
                
                // Créer une image simple avec GD (si disponible)
                if (extension_loaded('gd')) {
                    $this->createSimpleImage($filepath, $mapping['color'], $mapping['text']);
                    $product->setImage($filename);
                    $io->writeln('Image générée pour: ' . $product->getName());
                } else {
                    $io->warning('Extension GD non disponible, impossible de générer des images');
                    break;
                }
            }
        }

        $this->entityManager->flush();
        
        $io->success('Images générées pour les produits !');

        return Command::SUCCESS;
    }

    private function createSimpleImage(string $filepath, string $color, string $text): void
    {
        $width = 300;
        $height = 300;
        
        $image = imagecreate($width, $height);
        
        // Convertir la couleur hex en RGB
        $r = hexdec(substr($color, 0, 2));
        $g = hexdec(substr($color, 2, 2));
        $b = hexdec(substr($color, 4, 2));
        
        $backgroundColor = imagecolorallocate($image, $r, $g, $b);
        $textColor = imagecolorallocate($image, 255, 255, 255);
        
        // Ajouter le texte au centre
        $fontSize = 5;
        $textWidth = imagefontwidth($fontSize) * strlen($text);
        $textHeight = imagefontheight($fontSize);
        
        $x = ($width - $textWidth) / 2;
        $y = ($height - $textHeight) / 2;
        
        imagestring($image, $fontSize, $x, $y, $text, $textColor);
        
        // Sauvegarder l'image
        imagepng($image, $filepath);
        imagedestroy($image);
    }
}