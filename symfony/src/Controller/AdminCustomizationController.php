<?php

namespace App\Controller;

use App\Repository\ConfigurationRepository;
use App\Twig\SiteConfigurationExtension;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/personnalisation', name: 'app_admin_customization_')]
class AdminCustomizationController extends AbstractController
{
    private const COLOR_KEYS = [
        'background_color',
        'primary_color',
        'secondary_color',
    ];

    private const IMAGE_FIELDS = [
        'logo' => 'logo',
        'banner_1' => 'banner_1',
        'banner_2' => 'banner_2',
        'banner_3' => 'banner_3',
        'home_club_riders_image' => 'home_club_riders_image',
        'home_visiting_riders_image' => 'home_visiting_riders_image',
    ];

    #[Route('', name: 'index', methods: ['GET', 'POST'])]
    // Save the site's visual settings and contact details, including uploaded images.
    public function index(
        Request $request,
        ConfigurationRepository $configurationRepository,
    ): Response {
        $settings = SiteConfigurationExtension::withHomeTextDefaults($configurationRepository->getAllAsArray());

        // Check this condition before continuing.
        if ($request->isMethod('POST')) {
            // Check this condition before continuing.
            if (!$this->isCsrfTokenValid('site_customization', $request->request->get('_token'))) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            // Process each item in the collection.
            foreach (self::COLOR_KEYS as $key) {
                $value = trim((string) $request->request->get($key, ''));

                // Check this condition before continuing.
                if (preg_match('/^#[0-9A-Fa-f]{6}$/', $value)) {
                    $configurationRepository->setValue($key, $value);
                } elseif ($value !== '') {
                    $this->addFlash('error', 'Une couleur doit être au format hexadécimal, par exemple #FAF6EE.');
                    return $this->redirectToRoute('app_admin_customization_index');
                }
            }

            $textFields = [
                'contact_address',
                'contact_phone',
                'contact_email',
                'home_tagline',
                'home_club_text',
                'home_club_riders_text',
                'home_visiting_riders_text',
            ];

            // Process each item in the collection.
            foreach ($textFields as $key) {
                $value = trim(str_replace("\r\n", "\n", (string) $request->request->get($key, '')));
                $configurationRepository->setValue($key, $value);
            }

            $uploadDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads/site';

            // Check this condition before continuing.
            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0775, true);
            }

            // Process each item in the collection.
            foreach (self::IMAGE_FIELDS as $field => $key) {
                $file = $request->files->get($field);

                // Check this condition before continuing.
                if (!$file instanceof UploadedFile) {
                    continue;
                }

                // Check this condition before continuing.
                if (!$file->isValid() || !in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
                    $this->addFlash('error', 'Un fichier image JPG, PNG, WEBP ou GIF est requis.');
                    return $this->redirectToRoute('app_admin_customization_index');
                }

                // Check this condition before continuing.
                if ($file->getSize() > 5 * 1024 * 1024) {
                    $this->addFlash('error', 'Chaque image doit faire 5 Mo maximum.');
                    return $this->redirectToRoute('app_admin_customization_index');
                }

                $newFilename = $key . '-' . bin2hex(random_bytes(6)) . '.' . $file->guessExtension();
                $file->move($uploadDirectory, $newFilename);

                $configurationRepository->setValue($key, '/uploads/site/' . $newFilename);
            }

            $this->addFlash('success', 'Les personnalisations ont été enregistrées.');
            return $this->redirectToRoute('app_admin_customization_index');
        }

        return $this->render('admin/customization/index.html.twig', [
            'settings' => $settings,
        ]);
    }
}
