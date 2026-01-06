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
    name: 'app:import-product-images',
    description: 'Importe les images des produits depuis le dossier images',
)]
class ImportProductImagesCommand extends Command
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
        
        $imagesDir = $this->projectDir . '/public/uploads/products/images';
        $targetDir = $this->projectDir . '/public/uploads/products';
        
        if (!is_dir($imagesDir)) {
            $io->error('Le dossier images n\'existe pas: ' . $imagesDir);
            return Command::FAILURE;
        }

        // Mapping des produits avec leurs noms de fichiers
        $imageMapping = [
            13 => 'chanel-no5.jpg',           // Chanel N°5
            14 => 'dior-sauvage.jpg',         // Dior Sauvage
            15 => 'ysl-black-opium.jpg',      // YSL Black Opium
            16 => 'rouge-dior.jpg',           // Rouge à lèvres Dior
            17 => 'mascara-lancome.jpg',      // Mascara Lancôme
            18 => 'fond-teint-loreal.jpg',    // Fond de teint L'Oréal
            19 => 'creme-lancome.jpg',        // Crème hydratante Lancôme
            20 => 'serum-dior.jpg',           // Sérum Dior
            21 => 'lait-chanel.jpg',          // Lait corporel Chanel
            22 => 'gel-douche-loreal.jpg',    // Gel douche L'Oréal
            23 => 'shampoing.jpg',            // Shampoing L'Oréal (nom de fichier adapté)
            24 => 'masque-lancome.jpg',       // Masque capillaire Lancôme
        ];

        $products = $this->productRepository->findAll();
        $imported = 0;

        foreach ($products as $product) {
            $productId = $product->getId();
            
            if (isset($imageMapping[$productId])) {
                $sourceFile = $imagesDir . '/' . $imageMapping[$productId];
                $targetFile = $targetDir . '/' . $imageMapping[$productId];
                
                if (file_exists($sourceFile)) {
                    // Copier l'image vers le dossier principal
                    if (copy($sourceFile, $targetFile)) {
                        $product->setImage($imageMapping[$productId]);
                        $io->writeln('✅ Image importée pour: ' . $product->getName() . ' (' . $imageMapping[$productId] . ')');
                        $imported++;
                    } else {
                        $io->error('❌ Erreur lors de la copie de: ' . $imageMapping[$productId]);
                    }
                } else {
                    $io->warning('⚠️  Image manquante: ' . $imageMapping[$productId] . ' pour ' . $product->getName());
                }
            }
        }

        $this->entityManager->flush();
        
        $io->success($imported . ' images importées avec succès !');

        return Command::SUCCESS;
    }
}