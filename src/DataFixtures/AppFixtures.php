<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create admin user
        $admin = new User();
        $admin->setEmail('admin@aurabloom.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('AuraBloom');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setIsVerified(true);
        $manager->persist($admin);

        // Create test user
        $user = new User();
        $user->setEmail('user@test.com');
        $user->setFirstName('Test');
        $user->setLastName('User');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'user123'));
        $user->setIsVerified(true);
        $manager->persist($user);

        // Create brands
        $brands = [
            ['name' => 'Chanel', 'description' => 'Marque de luxe française'],
            ['name' => 'Dior', 'description' => 'Maison de couture et parfumerie française'],
            ['name' => "L'Oréal", 'description' => 'Leader mondial des cosmétiques'],
            ['name' => 'Yves Saint Laurent', 'description' => 'Marque de luxe française'],
            ['name' => 'Lancôme', 'description' => 'Marque française de cosmétiques de luxe'],
        ];

        $brandEntities = [];
        foreach ($brands as $brandData) {
            $brand = new Brand();
            $brand->setName($brandData['name']);
            $brand->setDescription($brandData['description']);
            $manager->persist($brand);
            $brandEntities[] = $brand;
        }

        // Create categories
        $categories = [
            ['name' => 'Parfums', 'description' => 'Parfums pour homme et femme'],
            ['name' => 'Maquillage', 'description' => 'Produits de maquillage'],
            ['name' => 'Soins du visage', 'description' => 'Crèmes et soins pour le visage'],
            ['name' => 'Soins du corps', 'description' => 'Produits pour le corps'],
            ['name' => 'Cheveux', 'description' => 'Soins capillaires'],
        ];

        $categoryEntities = [];
        foreach ($categories as $categoryData) {
            $category = new Category();
            $category->setName($categoryData['name']);
            $category->setDescription($categoryData['description']);
            $manager->persist($category);
            $categoryEntities[] = $category;
        }

        // Create products
        $products = [
            // Parfums
            ['name' => 'Chanel N°5', 'description' => 'Le parfum mythique de Chanel, un classique intemporel aux notes florales.', 'price' => 269.900, 'stock' => 25, 'category' => 0, 'brand' => 0],
            ['name' => 'Dior Sauvage', 'description' => 'Parfum masculin aux notes fraîches et épicées.', 'price' => 239.900, 'stock' => 30, 'category' => 0, 'brand' => 1],
            ['name' => 'YSL Black Opium', 'description' => 'Parfum féminin addictif aux notes de café et vanille.', 'price' => 255.000, 'stock' => 20, 'category' => 0, 'brand' => 3],
            
            // Maquillage
            ['name' => 'Rouge à lèvres Dior', 'description' => 'Rouge à lèvres longue tenue, couleur intense.', 'price' => 119.900, 'stock' => 50, 'category' => 1, 'brand' => 1],
            ['name' => 'Mascara Lancôme', 'description' => 'Mascara volumateur pour des cils spectaculaires.', 'price' => 89.900, 'stock' => 40, 'category' => 1, 'brand' => 4],
            ['name' => 'Fond de teint L\'Oréal', 'description' => 'Fond de teint couvrance parfaite, tenue 24h.', 'price' => 59.900, 'stock' => 35, 'category' => 1, 'brand' => 2],
            
            // Soins du visage
            ['name' => 'Crème hydratante Lancôme', 'description' => 'Crème hydratante anti-âge pour tous types de peau.', 'price' => 195.000, 'stock' => 15, 'category' => 2, 'brand' => 4],
            ['name' => 'Sérum Dior', 'description' => 'Sérum concentré pour une peau éclatante.', 'price' => 285.000, 'stock' => 12, 'category' => 2, 'brand' => 1],
            
            // Soins du corps
            ['name' => 'Lait corporel Chanel', 'description' => 'Lait hydratant parfumé pour le corps.', 'price' => 165.000, 'stock' => 18, 'category' => 3, 'brand' => 0],
            ['name' => 'Gel douche L\'Oréal', 'description' => 'Gel douche nourrissant aux huiles essentielles.', 'price' => 38.900, 'stock' => 60, 'category' => 3, 'brand' => 2],
            
            // Cheveux
            ['name' => 'Shampoing L\'Oréal', 'description' => 'Shampoing réparateur pour cheveux abîmés.', 'price' => 47.900, 'stock' => 45, 'category' => 4, 'brand' => 2],
            ['name' => 'Masque capillaire Lancôme', 'description' => 'Masque nourrissant pour cheveux secs.', 'price' => 105.000, 'stock' => 22, 'category' => 4, 'brand' => 4],
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData['name']);
            $product->setDescription($productData['description']);
            $product->setPrice($productData['price']);
            $product->setStock($productData['stock']);
            $product->setCategory($categoryEntities[$productData['category']]);
            $product->setBrand($brandEntities[$productData['brand']]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}