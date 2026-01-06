<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/security-test')]
#[IsGranted('ROLE_ADMIN')]
class SecurityTestController extends AbstractController
{
    #[Route('/', name: 'app_security_test')]
    public function index(): Response
    {
        return $this->render('security_test/index.html.twig');
    }

    #[Route('/xss-test', name: 'app_security_xss_test')]
    public function xssTest(Request $request): Response
    {
        $userInput = $request->query->get('input', '<script>alert("XSS Attack!")</script>');
        
        return $this->render('security_test/xss.html.twig', [
            'userInput' => $userInput,
        ]);
    }

    #[Route('/sql-injection-test', name: 'app_security_sql_test')]
    public function sqlInjectionTest(Request $request, ProductRepository $productRepository): Response
    {
        $searchTerm = $request->query->get('search', "'; DROP TABLE product; --");
        
        // Méthode SÉCURISÉE avec Doctrine (protection automatique)
        $safeResults = $productRepository->createQueryBuilder('p')
            ->where('p.name LIKE :search')
            ->setParameter('search', '%' . $searchTerm . '%')
            ->getQuery()
            ->getResult();

        return $this->render('security_test/sql.html.twig', [
            'searchTerm' => $searchTerm,
            'results' => $safeResults,
        ]);
    }

    #[Route('/csrf-test', name: 'app_security_csrf_test')]
    public function csrfTest(Request $request): Response
    {
        $message = '';
        
        if ($request->isMethod('POST')) {
            // Vérification du token CSRF
            if ($this->isCsrfTokenValid('test_action', $request->request->get('_token'))) {
                $message = 'Action autorisée - Token CSRF valide !';
            } else {
                $message = 'Action bloquée - Token CSRF invalide !';
            }
        }

        return $this->render('security_test/csrf.html.twig', [
            'message' => $message,
        ]);
    }
}