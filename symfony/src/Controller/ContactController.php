<?php

namespace App\Controller;


// Main controller for contact pages and actions.
use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    // Process the contact form and send the message by email.
    public function index(
        Request $request,
        MailerInterface $mailer
    ): Response {
        $form = $this->createForm(ContactType::class);

        $form->handleRequest($request);

        // Check this condition before continuing.
        if ($form->isSubmitted() && $form->isValid()) {

            $data = $form->getData();

            $email = (new Email())
                ->from('contact@poneyclub-bazas.fr')
                ->to('sarah.casabianca@gmail.com')
                ->replyTo($data['email'])
                ->subject($data['subject'])
                ->text(
                    "Nouveau message depuis le site du Poney Club de Bazas\n\n"
                    . "Nom : " . $data['name'] . "\n"
                    . "E-mail : " . $data['email'] . "\n\n"
                    . "Message :\n" . $data['message']
                );

            $mailer->send($email);

            $this->addFlash(
                'success',
                'Votre message a bien été envoyé !'
            );

            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'contactForm' => $form->createView(),
        ]);
    }
}
