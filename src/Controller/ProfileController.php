<?php

namespace App\Controller;

use App\Entity\Address;
use App\Form\AddressType;
use App\Repository\AddressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/profile')]
#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('/', name: 'app_profile')]
    public function index(): Response
    {
        return $this->render('profile/index.html.twig');
    }

    #[Route('/addresses', name: 'app_profile_addresses')]
    public function addresses(AddressRepository $addressRepository): Response
    {
        $addresses = $addressRepository->findBy(['user' => $this->getUser()]);

        return $this->render('profile/addresses.html.twig', [
            'addresses' => $addresses,
        ]);
    }

    #[Route('/address/new', name: 'app_profile_address_new')]
    public function newAddress(Request $request, EntityManagerInterface $entityManager): Response
    {
        $address = new Address();
        $address->setUser($this->getUser());
        
        $form = $this->createForm(AddressType::class, $address);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($address);
            $entityManager->flush();

            $this->addFlash('success', 'Adresse ajoutée avec succès !');
            return $this->redirectToRoute('app_profile_addresses');
        }

        return $this->render('profile/address_form.html.twig', [
            'form' => $form,
            'title' => 'Nouvelle adresse',
        ]);
    }

    #[Route('/address/{id}/edit', name: 'app_profile_address_edit')]
    public function editAddress(Request $request, Address $address, EntityManagerInterface $entityManager): Response
    {
        if ($address->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(AddressType::class, $address);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Adresse modifiée avec succès !');
            return $this->redirectToRoute('app_profile_addresses');
        }

        return $this->render('profile/address_form.html.twig', [
            'form' => $form,
            'title' => 'Modifier l\'adresse',
        ]);
    }

    #[Route('/address/{id}/delete', name: 'app_profile_address_delete', methods: ['POST'])]
    public function deleteAddress(Request $request, Address $address, EntityManagerInterface $entityManager): Response
    {
        if ($address->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete'.$address->getId(), $request->request->get('_token'))) {
            $entityManager->remove($address);
            $entityManager->flush();
            $this->addFlash('success', 'Adresse supprimée avec succès !');
        }

        return $this->redirectToRoute('app_profile_addresses');
    }
}