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
    name: 'app:add-product-images',
    description: 'Ajoute des images placeholder aux produits',
)]
class AddProductImagesCommand extends Command
{
    public function __construct(
        private ProductRepository $productRepository,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $products = $this->productRepository->findAll();
        
        $imageMapping = [
            'Chanel N°5' => 'chanel-no5.jpg',
            'Dior Sauvage' => 'dior-sauvage.jpg',
            'YSL Black Opium' => 'ysl-black-opium.jpg',
            'Rouge à lèvres Dior' => 'rouge-dior.jpg',
            'Mascara Lancôme' => 'mascara-lancome.jpg',
            'Fond de teint L\'Oréal' => 'fond-teint-loreal.jpg',
            'Crème hydratante Lancôme' => 'creme-lancome.jpg',
            'Sérum Dior' => 'serum-dior.jpg',
            'Lait corporel Chanel' => 'lait-chanel.jpg',
            'Gel douche L\'Oréal' => 'gel-douche-loreal.jpg',
            'Shampoing L\'Oréal' => 'shampoing-loreal.jpg',
            'Masque capillaire Lancôme' => 'masque-lancome.jpg',
        ];

        foreach ($products as $product) {
            if (!$product->getImage() && isset($imageMapping[$product->getName()])) {
                $product->setImage($imageMapping[$product->getName()]);
                $io->writeln('Image ajoutée pour: ' . $product->getName());
            }
        }

        $this->entityManager->flush();
        
        $io->success('Images placeholder ajoutées aux produits !');

        return Command::SUCCESS;
    }
}