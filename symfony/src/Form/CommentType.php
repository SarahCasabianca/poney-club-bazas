<?php

namespace App\Form;


// FEATURE:COMMENTS (1/10) - comment form (pseudo + message) shown under each article -> created in BlogController::show
use App\Entity\Comment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CommentType extends AbstractType
{
    // Only pseudo and content are fields: article and date are set by the controller, not the visitor.
    // maxlength only helps the browser; the real rules are the Assert constraints in the Comment entity.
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

    // data_class: the submitted values fill a Comment object. CSRF protection is on by default; this is its error text.

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Comment::class,
            'csrf_message' => 'Le formulaire a expiré ou est invalide. Merci de le renvoyer.',
        ]);
    }
}
