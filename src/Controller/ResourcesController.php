<?php

declare(strict_types = 1);

namespace App\Controller;

use App\Model\MendeleevTable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/state-of-the-earth/resources', name: 'resources')]
final class ResourcesController extends AbstractController
{
    #[Route('/atoms/atom/{atomKey}', name: '_atoms_atom', requirements: ['atomKey' => '[a-z]+'], methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function atom(string $atomKey, TranslatorInterface $translator): Response
    {
        if (! MendeleevTable::isValidAtomKey($atomKey)) {
            throw $this->createNotFoundException();
        }

        return $this->render('resources/atoms/atom.html.twig', [
            'atomKey'    => $atomKey,
            'atom'       => MendeleevTable::getAtom($atomKey),
            'title'      => $translator->trans('front.nav.resources.atoms.' . $atomKey . '.label'),
            'breadcrumb' => [
                [
                    'link'  => $this->generateUrl('home'),
                    'text'  => $translator->trans('front.nav.home.label'),
                    'title' => $translator->trans('front.nav.home.title'),
                ],
                [
                    'link'  => $this->generateUrl('resources_index'),
                    'text'  => $translator->trans('front.nav.resources.label'),
                    'title' => $translator->trans('front.nav.resources.title'),
                ],
                [
                    'link'  => $this->generateUrl('resources_atoms_index'),
                    'text'  => $translator->trans('front.nav.resources.atoms.label'),
                    'title' => $translator->trans('front.nav.resources.atoms.title'),
                ],
                [
                    'text'  => $translator->trans('front.nav.resources.atoms.' . $atomKey . '.label'),
                    'title' => $translator->trans('front.nav.resources.atoms.' . $atomKey . '.title'),
                ],
            ],
        ]);
    }

    #[Route('/atoms', name: '_atoms_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function atomsIndex(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/atoms/index.html.twig',
            [
                'atoms'      => MendeleevTable::getAtoms(),
                'title'      => $translator->trans('front.nav.resources.atoms.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.atoms.label'),
                        'title' => $translator->trans('front.nav.resources.atoms.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/energy-flows/cosmic-background-radiation', name: '_energy_flows_cosmic_background_radiation', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsCosmicBackgroundRadiation(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/energy_flows/cosmic_background_radiation.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.energyflows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.energyflows.cosmic_background_radiation.label'),
                        'title' => $translator->trans('front.nav.resources.energyflows.cosmic_background_radiation.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/energy-flows/gravitation', name: '_energy_flows_gravitation', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsGravitation(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/energy_flows/gravitation.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.energyflows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.energyflows.gravitation.label'),
                        'title' => $translator->trans('front.nav.resources.energyflows.gravitation.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/energy-flows', name: '_energy_flows_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsIndex(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/energy_flows/index.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.energyflows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.energyflows.label'),
                        'title' => $translator->trans('front.nav.resources.energyflows.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/energy-flows/nuclear-disintegration-fission-and-fusion', name: '_energy_flows_nuclear_disintegration_fission_and_fusion', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsNuclearDisintegrationFissionAndFusion(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/energy_flows/nuclear_disintegration_fission_and_fusion.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.energyflows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.energyflows.nuclear_disintegration_fission_and_fusion.label'),
                        'title' => $translator->trans('front.nav.resources.energyflows.nuclear_disintegration_fission_and_fusion.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/energy-flows/star-radiation', name: '_energy_flows_star_radiation', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsStarRadiation(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/energy_flows/star_radiation.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.energyflows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.energyflows.star_radiation.label'),
                        'title' => $translator->trans('front.nav.resources.energyflows.star_radiation.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/energy-flows/surface-geothermal', name: '_energy_flows_surface_geothermal', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsSurfaceGeothermal(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/energy_flows/surface_geothermal.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.energyflows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.energyflows.surface_geothermal.label'),
                        'title' => $translator->trans('front.nav.resources.energyflows.surface_geothermal.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('', name: '_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function index(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/index.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/inorganic-compounds-and-minerals', name: '_inorganic_compounds_minerals_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function inorganicCompoundsMineralsIndex(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/inorganic_compounds_minerals/index.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.inorganic_compounds_minerals.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.inorganic_compounds_minerals.label'),
                        'title' => $translator->trans('front.nav.resources.inorganic_compounds_minerals.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/resources/organic-compounds-and-biological', name: '_organic_compounds_biological_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function organicCompoundsBiologicalIndex(TranslatorInterface $translator): Response
    {
        return $this->render(
            'resources/organic_compounds_biological/index.html.twig',
            [
                'title'      => $translator->trans('front.nav.resources.organic_compounds_biological.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('resources_index'),
                        'text'  => $translator->trans('front.nav.resources.label'),
                        'title' => $translator->trans('front.nav.resources.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.resources.organic_compounds_biological.label'),
                        'title' => $translator->trans('front.nav.resources.organic_compounds_biological.title'),
                    ],
                ],
            ]
        );
    }
}
