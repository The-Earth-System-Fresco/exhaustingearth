<?php

declare(strict_types = 1);

namespace App\Controller;

use App\Model\MendeleevTable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/resources', name: 'resources')]
final class ResourcesController extends AbstractController
{
    #[Route('/atoms/atom/{atomKey}', name: '_atoms_atom', requirements: ['atomKey' => '[a-z]+'], methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function atom(string $atomKey): Response
    {
        if (! MendeleevTable::isValidAtomKey($atomKey)) {
            throw $this->createNotFoundException();
        }

        return $this->render('resources/atoms/atom.html.twig', [
            'atomKey' => $atomKey,
            'atom'    => MendeleevTable::getAtom($atomKey),
        ]);
    }

    #[Route('/atoms', name: '_atoms_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function atomsIndex(): Response
    {
        return $this->render('resources/atoms/index.html.twig');
    }

    #[Route('/energy-flows/cosmic-background-radiation', name: '_energy_flows_cosmic_background_radiation', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsCosmicBackgroundRadiation(): Response
    {
        return $this->render('resources/energy_flows/cosmic_background_radiation.html.twig');
    }

    #[Route('/energy-flows/gravitation', name: '_energy_flows_gravitation', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsGravitation(): Response
    {
        return $this->render('resources/energy_flows/gravitation.html.twig');
    }

    #[Route('/energy-flows', name: '_energy_flows_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsIndex(): Response
    {
        return $this->render('resources/energy_flows/index.html.twig');
    }

    #[Route('/energy-flows/nuclear-disintegration-fission-and-fusion', name: '_energy_flows_nuclear_disintegration_fission_and_fusion', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsNuclearDisintegrationFissionAndFusion(): Response
    {
        return $this->render('resources/energy_flows/nuclear_disintegration_fission_and_fusion.html.twig');
    }

    #[Route('/energy-flows/star-radiation', name: '_energy_flows_star_radiation', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsStarRadiation(): Response
    {
        return $this->render('resources/energy_flows/star_radiation.html.twig');
    }

    #[Route('/energy-flows/surface-geothermal', name: '_energy_flows_surface_geothermal', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function energyFlowsSurfaceGeothermal(): Response
    {
        return $this->render('resources/energy_flows/surface_geothermal.html.twig');
    }

    #[Route('', name: '_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function index(): Response
    {
        return $this->render('resources/index.html.twig');
    }

    #[Route('/inorganic-compounds-and-minerals', name: '_inorganic_compounds_minerals_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function inorganicCompoundsMineralsIndex(): Response
    {
        return $this->render('resources/inorganic_compounds_minerals/index.html.twig');
    }

    #[Route('/resources/inorganic-compounds-and-biological', name: '_organic_compounds_biological_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function organicCompoundsBiologicalIndex(): Response
    {
        return $this->render('resources/organic_compounds_biological/index.html.twig');
    }
}
