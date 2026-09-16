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
    /**
     * Calls MendeleevTable::getAbundanceRarityColor to determine a background color for the element's crustal abundance.
     */
    public function getAbundanceRarityColor(string $elementKey, string $location): string
    {
        return MendeleevTable::getAbundanceRarityColor($elementKey, $location);
    }

    /**
     * Determines an aggregated criticality color across multiple sources for a given atom array.
     *
     * Rules (applied in sequence, later ones override earlier ones):
     * - Start from abundance rarity color on crust (fallback 'green' if invalid).
     * - If only 'low' values exist across sources => 'teal'.
     * - If one or more 'average' values exist => 'yellow'.
     * - If exactly one 'high' (no 'extreme') and at least 3 total values => 'orange'.
     * - If 2 or more combined 'high'/'extreme' and at least 5 total values => 'red'.
     */
    public function getCriticalityColor(string $atomName): string
    {
        if (empty($atomName)) {
            return 'green';
        }

        $atom = MendeleevTable::getAtom($atomName);

        // Required keys (data sources + element key)
        $required = [
            'eudggrow',
            'usgsnmic',
            'chinasdr',
            'indiamom',
            'japanaist',
            'canadagoc',
            'ukbgs',
            'ieagcmo',
            'key',
        ];

        if (array_any($required, static fn ($k) => ! array_key_exists($k, $atom))) {
            return 'green';
        }

        // Baseline color from abundance rarity (crust)
        $color = 'green';

        // Collect normalized values from all sources, skip "N/A"
        $sources = ['eudggrow', 'usgsnmic', 'chinasdr', 'indiamom', 'japanaist', 'canadagoc', 'ukbgs', 'ieagcmo'];
        $values = [];

        foreach ($sources as $src) {
            foreach ($atom[$src] as $v) {
                if (! is_string($v)) {
                    continue;
                }
                $rarityOccurence = mb_strtolower(mb_trim($v));
                if ($rarityOccurence === '' || $rarityOccurence === 'n/a') {
                    continue;
                }
                if (str_contains($rarityOccurence, 'low') || str_contains($rarityOccurence, 'average') || str_contains($rarityOccurence, 'high') || str_contains($rarityOccurence, 'extreme')) {
                    $values[] = $rarityOccurence;
                }
            }
        }

        $total = count($values);
        if ($total === 0) {
            return $color; // keep baseline if no usable values
        }

        $lowCount = 0;
        $avgCount = 0;
        $highCount = 0;
        $extremeCount = 0;

        foreach ($values as $rarityOccurence) {
            if (str_contains($rarityOccurence, 'extreme')) {
                ++$extremeCount;

                continue;
            }
            if (str_contains($rarityOccurence, 'high')) {
                ++$highCount;

                continue;
            }
            if (str_contains($rarityOccurence, 'average') || str_contains($rarityOccurence, 'medium')) {
                ++$avgCount;

                continue;
            }
            if (str_contains($rarityOccurence, 'low')) {
                ++$lowCount;
            }
        }

        // Apply escalation rules
        if ($lowCount === $total) {
            $color = 'teal';
        }

        if ($avgCount >= 1) {
            $color = 'yellow';
        }

        if ($highCount === 1 && $extremeCount === 0 && $total >= 3) {
            $color = 'orange';
        }

        if (($highCount + $extremeCount) >= 2 && $total >= 5) {
            $color = 'red';
        }

        return $color;
    }

    #[Override]
    public function getFilters(): array
    {
        return [
            // Background color based on crustal abundance, calls MendeleevTable::getAbundanceRarityColor
            new TwigFilter('abundance_rarity_color', [$this, 'getAbundanceRarityColor']),
            // Background color for qualitative risk/severity levels
            new TwigFilter('risk_color', [$this, 'getRiskColor']),
            // Aggregated rarity across crust, ocean and atmosphere
            new TwigFilter('global_rarity_color', [$this, 'getGlobalRarityColor']),
            // Aggregated cross-source criticality color for an atom
            new TwigFilter('criticality_color', [$this, 'getCriticalityColor']),
            // Returns a compact string of presence emojis based on abundances
            new TwigFilter('presence_emojis', [$this, 'getPresenceEmojis']),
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
     * Computes a global rarity color across crust, ocean, and atmosphere.
     * Defaults to 'red'. Otherwise, returns the first color found among:
     * 'orange', 'yellow', 'teal', 'green' in that priority order if present in any of the three media.
     */
    public function getGlobalRarityColor(string $elementKey): string
    {
        $colors = [
            MendeleevTable::getAbundanceRarityColor($elementKey, 'crust'),
            MendeleevTable::getAbundanceRarityColor($elementKey, 'ocean'),
            MendeleevTable::getAbundanceRarityColor($elementKey, 'atmosphere'),
        ];

        foreach (['green', 'teal', 'yellow', 'orange', 'red'] as $wanted) {
            if (in_array($wanted, $colors, true)) {
                return $wanted;
            }
        }

        return 'green';
    }

    /**
     * Returns a compact string of presence emojis (⛏️, 🌊, 💨) for an element key.
     * Order: ⛏️ if crustalAbundance > 0, 🌊 if oceanicAbundance > 0, 💨 if atmosphericAbundance > 0.
     */
    public function getPresenceEmojis(string $elementKey): string
    {
        if (! MendeleevTable::isValidAtomKey($elementKey)) {
            return '';
        }

        $atom = MendeleevTable::getAtom($elementKey);

        $out = '';
        if (($atom['crustalAbundance'] ?? 0.0) > 0.0) {
            $out .= '⛏️';
        }
        if (($atom['oceanicAbundance'] ?? 0.0) > 0.0) {
            $out .= '🌊';
        }
        if (($atom['atmosphericAbundance'] ?? 0.0) > 0.0) {
            $out .= '💨';
        }

        return $out;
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
