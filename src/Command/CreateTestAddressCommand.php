<?php

namespace App\Command;

use App\Entity\Address;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:create-test-address',
    description: 'Crée une adresse de test pour l\'utilisateur test',
)]
class CreateTestAddressCommand extends Command
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $user = $this->userRepository->findOneBy(['email' => 'user@test.com']);
        
        if (!$user) {
            $io->error('Utilisateur test non trouvé');
            return Command::FAILURE;
        }

        // Vérifier si l'utilisateur a déjà des adresses
        if ($user->getAddresses()->count() > 0) {
            $io->success('L\'utilisateur a déjà des adresses');
            return Command::SUCCESS;
        }

        $address = new Address();
        $address->setUser($user);
        $address->setStreet('123 Avenue Habib Bourguiba');
        $address->setCity('Tunis');
        $address->setPostalCode('1000');
        $address->setCountry('Tunisie');

        $this->entityManager->persist($address);
        $this->entityManager->flush();
        
        $io->success('Adresse de test créée pour user@test.com');

        return Command::SUCCESS;
    }
}