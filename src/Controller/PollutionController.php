<?php

declare(strict_types = 1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/pollution', name: 'app_pollution')]
final class PollutionController extends AbstractController
{
    #[Route('/atmospheric-aerosol-loading', name: '_atmospheric_aerosol_loading')]
    public function atmosphericAerosolLoading(): Response
    {
        return $this->render('pollution/atmospheric_aerosol_loading.html.twig');
    }

    #[Route('/biogeochemical-flows', name: '_biogeochemical_flows')]
    public function biogeochemicalFlows(): Response
    {
        return $this->render('pollution/biogeochemical_flows.html.twig');
    }

    #[Route('/biosphere-integrity', name: '_biosphere_integrity')]
    public function biosphereIntegrity(): Response
    {
        return $this->render('pollution/biosphere_integrity.html.twig');
    }

    #[Route('/climate-change', name: '_climate_change')]
    public function climateChange(): Response
    {
        return $this->render('pollution/climate_change.html.twig');
    }

    #[Route('/freshwater-change', name: '_freshwater_change')]
    public function freshwaterChange(): Response
    {
        return $this->render('pollution/freshwater_change.html.twig');
    }

    #[Route('', name: '_index')]
    public function index(): Response
    {
        return $this->render('pollution/index.html.twig');
    }

    #[Route('/land-system-change', name: '_land_system_change')]
    public function landSystemChange(): Response
    {
        return $this->render('pollution/land_system_change.html.twig');
    }

    #[Route('/novel-entities', name: '_novel_entities')]
    public function novelEntities(): Response
    {
        return $this->render('pollution/novel_entities.html.twig');
    }

    #[Route('/ocean-acidification', name: '_ocean_acidification')]
    public function oceanAcidification(): Response
    {
        return $this->render('pollution/ocean_acidification.html.twig');
    }

    #[Route('/stratospheric-ozone-depletion', name: '_stratospheric_ozone_depletion')]
    public function stratosphericOzoneDepletion(): Response
    {
        return $this->render('pollution/stratospheric_ozone_depletion.html.twig');
    }
}
