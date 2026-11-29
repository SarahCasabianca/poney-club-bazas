<?php

namespace App\Twig;

use App\Repository\ConfigurationRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class SiteConfigurationExtension extends AbstractExtension implements GlobalsInterface
{
    // Initialize the SiteConfigurationExtension object and its default values.
    public function __construct(
        private ConfigurationRepository $configurationRepository
    ) {
    }

    // Return the globals value.
    public function getGlobals(): array
    {
        $configuration = $this->configurationRepository->getAllAsArray();

        return [
            'site_config' => $configuration,
            'site_background' => $configuration['background_color'] ?? '#FAF6EE',
        ];
    }
}
