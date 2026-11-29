<?php

namespace App\Form;


// Form fields and validation for comments.
use App\Entity\Comment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CommentType extends AbstractType
{
    // Define the fields used to post a blog comment.
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('pseudo', TextType::class, [
                'label' => 'Votre pseudo',
                'attr' => ['maxlength' => 100, 'autocomplete' => 'nickname'],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Votre commentaire',
                'attr' => ['rows' => 4, 'maxlength' => 1000],
            ])
        ;
    }

    // Set the default options for this form.

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Comment::class,
            'csrf_message' => 'Le formulaire a expiré ou est invalide. Merci de le renvoyer.',
        ]);
    }
}
