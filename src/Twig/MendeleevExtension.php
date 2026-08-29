<?php

declare(strict_types = 1);

namespace App\Twig;

use App\Model\MendeleevTable;
use Override;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class MendeleevExtension extends AbstractExtension
{
    #[Override]
    public function getFilters(): array
    {
        return [
            // Background color based on crustal abundance, calls MendeleevTable::getRarityColor
            new TwigFilter('rarity_color', [$this, 'getRarityColor']),
            // Background color for qualitative risk/severity levels
            new TwigFilter('risk_color', [$this, 'getRiskColor']),
        ];
    }

    #[Override]
    public function getFunctions(): array
    {
        return [
            // Returns metadata (full name + flag emoji) for a given source key
            new TwigFunction('source_meta', [$this, 'getSourceMeta']),
        ];
    }

    /**
     * Calls MendeleevTable::getRarityColor to determine a background color for the element's crustal abundance.
     * Falls back to computing the color from the atom data if the returned value is 'white'.
     */
    public function getRarityColor(string $elementKey): string
    {
        $color = MendeleevTable::getRarityColor($elementKey);

        if ($color !== 'white') {
            return $color;
        }

        // Safe fallback based on the abundance thresholds described in MendeleevTable
        $abundance = (float)(MendeleevTable::getAtom($elementKey)['crustalAbundance']);

        return match (true) {
            $abundance <= 0.001 => 'red',
            $abundance <= 0.01  => 'orange',
            $abundance <= 0.1   => 'yellow',
            $abundance <= 1.0   => 'teal',
            default             => 'green',
        };
    }

    /**
     * Maps qualitative values ('low', 'average'/'medium', 'high') to background colors.
     */
    public function getRiskColor(?string $level): string
    {
        $v = mb_strtolower((string)$level);

        return match ($v) {
            'low'               => 'yellow',
            'average', 'medium' => 'orange',
            'high'              => 'red',
            default             => '#3b82f6', // blue fallback (used for N/A elsewhere)
        };
    }

    /**
     * Returns the source's full name and a representative country/institution flag.
     *
     * @return array{name: string, flag: string}
     */
    public function getSourceMeta(string $key): array
    {
        return match ($key) {
            'eudggrow'  => ['name' => 'European Commission — DG GROW', 'flag' => '🇪🇺'],
            'usgsnmic'  => ['name' => 'United States Geological Survey — NMIC', 'flag' => '🇺🇸'],
            'chinasdr'  => ['name' => 'China Statistical Data Repository', 'flag' => '🇨🇳'],
            'indiamom'  => ['name' => 'India — Ministry of Mines', 'flag' => '🇮🇳'],
            'japanaist' => ['name' => 'Japan — AIST', 'flag' => '🇯🇵'],
            'canadagoc' => ['name' => 'Government of Canada', 'flag' => '🇨🇦'],
            'ukbgs'     => ['name' => 'United Kingdom — British Geological Survey', 'flag' => '🇬🇧'],
            'ieagcmo'   => ['name' => 'International Energy Agency — Global Critical Minerals Outlook', 'flag' => '🌐'],
            default     => ['name' => $key, 'flag' => '🌐'],
        };
    }
}
