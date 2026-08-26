<?php

declare(strict_types = 1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/state-of-the-earth/pollution', name: 'pollution')]
final class PollutionController extends AbstractController
{
    #[Route('/atmospheric-aerosol-loading', name: '_atmospheric_aerosol_loading', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function atmosphericAerosolLoading(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/atmospheric_aerosol_loading.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.atmospheric_aerosol_loading.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.atmospheric_aerosol_loading.label'),
                        'title' => $translator->trans('front.nav.pollution.atmospheric_aerosol_loading.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/biogeochemical-flows', name: '_biogeochemical_flows', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function biogeochemicalFlows(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/biogeochemical_flows.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.biogeochemical_flows.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.biogeochemical_flows.label'),
                        'title' => $translator->trans('front.nav.pollution.biogeochemical_flows.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/biosphere-integrity', name: '_biosphere_integrity', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function biosphereIntegrity(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/biosphere_integrity.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.biosphere_integrity.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.biosphere_integrity.label'),
                        'title' => $translator->trans('front.nav.pollution.biosphere_integrity.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/climate-change', name: '_climate_change', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function climateChange(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/climate_change.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.climate_change.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.climate_change.label'),
                        'title' => $translator->trans('front.nav.pollution.climate_change.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/freshwater-change', name: '_freshwater_change', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function freshwaterChange(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/freshwater_change.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.freshwater_change.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.freshwater_change.label'),
                        'title' => $translator->trans('front.nav.pollution.freshwater_change.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('', name: '_index', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function index(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/index.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/land-system-change', name: '_land_system_change', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function landSystemChange(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/land_system_change.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.land_system_change.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.land_system_change.label'),
                        'title' => $translator->trans('front.nav.pollution.land_system_change.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/novel-entities', name: '_novel_entities', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function novelEntities(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/novel_entities.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.novel_entities.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.novel_entities.label'),
                        'title' => $translator->trans('front.nav.pollution.novel_entities.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/ocean-acidification', name: '_ocean_acidification', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function oceanAcidification(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/ocean_acidification.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.ocean_acidification.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.ocean_acidification.label'),
                        'title' => $translator->trans('front.nav.pollution.ocean_acidification.title'),
                    ],
                ],
            ]
        );
    }

    #[Route('/stratospheric-ozone-depletion', name: '_stratospheric_ozone_depletion', methods: ['GET', 'HEAD', 'OPTIONS'])]
    public function stratosphericOzoneDepletion(TranslatorInterface $translator): Response
    {
        return $this->render(
            'pollution/stratospheric_ozone_depletion.html.twig',
            [
                'title'      => $translator->trans('front.nav.pollution.stratospheric_ozone_depletion.label'),
                'breadcrumb' => [
                    [
                        'link'  => $this->generateUrl('home'),
                        'text'  => $translator->trans('front.nav.home.label'),
                        'title' => $translator->trans('front.nav.home.title'),
                    ],
                    [
                        'link'  => $this->generateUrl('pollution_index'),
                        'text'  => $translator->trans('front.nav.pollution.label'),
                        'title' => $translator->trans('front.nav.pollution.title'),
                    ],
                    [
                        'text'  => $translator->trans('front.nav.pollution.stratospheric_ozone_depletion.label'),
                        'title' => $translator->trans('front.nav.pollution.stratospheric_ozone_depletion.title'),
                    ],
                ],
            ]
        );
    }
}
