<?php

declare(strict_types = 1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Home Controller - Basic info.
 */
final class HomeController extends AbstractController
{
    #[Route('/about', name: 'about', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function about(TranslatorInterface $translator): Response
    {
        return $this->render(
            'home/about.html.twig',
            [
                'title'      => $translator->trans('front.nav.about.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.about.label'),
                        'title' => $translator->trans('front.nav.about.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/home', name: 'home', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function home(): Response
    {
        return $this->render('home/home.html.twig');
    }

    #[Route('/legal', name: 'legal', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function legal(TranslatorInterface $translator): Response
    {
        return $this->render(
            'home/legal.html.twig',
            [
                'title'      => $translator->trans('front.nav.about.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.legal.label'),
                        'title' => $translator->trans('front.nav.legal.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/state-of-the-earth', name: 'state', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function stateOfTheEarth(TranslatorInterface $translator): Response
    {
        return $this->render(
            'home/state.html.twig',
            [
                'title'      => $translator->trans('front.nav.state.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.state.label'),
                        'title' => $translator->trans('front.nav.state.title'),
                    ],
                ],
            ]
        );
    }
}
