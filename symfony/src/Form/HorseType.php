<?php

namespace App\Form;

use App\Entity\Horse;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;

class HorseType extends AbstractType
{
    // Define the fields used to create or edit a horse.
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom',
            ])
            ->add('breed', TextType::class, [
                'label' => 'Race',
                'required' => false,
            ])
            ->add('coat', TextType::class, [
                'label' => 'Robe',
                'required' => false,
            ])
            ->add('gender', ChoiceType::class, [
                'label' => 'Sexe',
                'required' => false,
                'placeholder' => 'Choisir une option',
                'choices' => [
                    'Jument' => 'Jument',
                    'Hongre' => 'Hongre',
                    'Étalon' => 'Étalon',
                ],
            ])
            ->add('birthdate', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('size', TextType::class, [
                'label' => 'Taille',
                'required' => false,
                'help' => 'Exemple : 1m25',
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'placeholder' => 'Choisir un statut',
                'choices' => [
                    'Actif' => 'Actif',
                    'Retraité' => 'Retraité',
                ],
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Photo',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image(maxSize: '5M', mimeTypesMessage: 'Merci de choisir une image valide.'),
                ],
                'help' => 'Formats image acceptés, 5 Mo maximum. Laisser vide pour conserver la photo actuelle.',
            ]);
    }

    // Set the default options for this form.

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Horse::class,
        ]);
    }
}
