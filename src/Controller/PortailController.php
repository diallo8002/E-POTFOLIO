<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/portail', name: 'app_portail')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }

    #[Route('/', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
           'title' => 'Mon CV',
           'age' => 19,
        ]);
    }
    #[Route('/procedures', name: 'app_procedures')]
    public function procedures(): Response
    {
        return $this->render('portail/procedures.html.twig');
    }
    #[Route('/sae103', name: 'app_sae103')]
    public function sae103(): Response
    {
        return $this->render('portail/sae103.html.twig');
    }
    #[Route('/mentions-legales', name: 'app_mentions')]
    public function mentions(): Response
    {
        return $this->render('portail/mentions-legales.html.twig');
    }
}
