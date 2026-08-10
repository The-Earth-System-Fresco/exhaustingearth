<?php

declare(strict_types = 1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Home Controller - Basic info.
 */
final class HomeController extends AbstractController
{
    #[Route('/home', name: 'front_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('home/home.html.twig');
    }
}
