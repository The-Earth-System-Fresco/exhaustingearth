<?php

declare(strict_types = 1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/resources', name: 'app_resources')]
final class ResourcesController extends AbstractController
{
    #[Route('/atoms', name: '_atoms_index')]
    public function atomsIndex(): Response
    {
        return $this->render('resources/atoms/index.html.twig');
    }

    #[Route('/energy-flows', name: '_energy_flows_index')]
    public function energyFlowsIndex(): Response
    {
        return $this->render('resources/energy_flows/index.html.twig');
    }

    #[Route('', name: '_index')]
    public function index(): Response
    {
        return $this->render('resources/index.html.twig');
    }

    #[Route('/inorganic-compounds-and-minerals', name: '_inorganic_compounds_minerals_index')]
    public function inorganicCompoundsMineralsIndex(): Response
    {
        return $this->render('resources/inorganic_compounds_minerals/index.html.twig');
    }

    #[Route('/resources/inorganic-compounds-and-biological', name: '_organic_compounds_biological_index')]
    public function organicCompoundsBiologicalIndex(): Response
    {
        return $this->render('resources/organic_compounds_biological/index.html.twig');
    }
}
