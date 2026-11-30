<?php

namespace App\Twig;

use App\Repository\ConfigurationRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class SiteConfigurationExtension extends AbstractExtension implements GlobalsInterface
{
    // Default home page texts, used when the admin has not customized them (or left them empty).
    public const HOME_TEXT_DEFAULTS = [
        'home_tagline' => 'Cadre familial, nature, dès 2 ans',
        'home_club_text' => "Au Poney Club de Bazas, Perrine vous accueille dans un cadre calme et familial, au milieu d'une clairière de pins et de châtaigniers, avec des allées de sable, des vues imprenables, le bleu du ciel et le vert des pins...\n\n"
            . "Découverte dès l'âge de 2 ans. Apprentissage ludique.\n\n"
            . "Un univers idéal pour venir gambader à dos de nos amis les poneys.\n\n"
            . "À 3 min du McDo et Super U.\nAccessible à vélo par piste cyclable.",
        'home_club_riders_text' => "Cours à l'année dès 2 ans, tous niveaux. Balades en forêt, obstacle, dressage et éthologie.",
        'home_visiting_riders_text' => 'Séance découverte, stages de perfectionnement et balades en forêt. Ouvert pendant les vacances scolaires, du lundi au vendredi.',
    ];

    // Fill in the default home texts for any missing or empty value.
    public static function withHomeTextDefaults(array $configuration): array
    {
        foreach (self::HOME_TEXT_DEFAULTS as $key => $default) {
            if (trim((string) ($configuration[$key] ?? '')) === '') {
                $configuration[$key] = $default;
            }
        }

        return $configuration;
    }

    // Initialize the SiteConfigurationExtension object and its default values.
    public function __construct(
        private ConfigurationRepository $configurationRepository
    ) {
    }

    // Return the globals value.
    public function getGlobals(): array
    {
        $configuration = self::withHomeTextDefaults($this->configurationRepository->getAllAsArray());

        return [
            'site_config' => $configuration,
            'site_background' => $configuration['background_color'] ?? '#FAF6EE',
        ];
    }
}
