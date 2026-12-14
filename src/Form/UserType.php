<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Validator\Constraints as Assert;
use Webmozart\Assert\Assert as WebmozartAssert;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
    ->add('email', EmailType::class, [
        'required'   => true,
        'empty_data' => 'email',
    ])
    ->add('password', RepeatedType::class, [
        'type' => PasswordType::class,
        'mapped' => false,
        'first_options' => [
            'label' => 'Mot de passe',
        ],
        'second_options' => [
            'label' => 'Confirmer le mot de passe',
        ],
        'invalid_message' => 'Les deux mots de passe doivent être identiques.',
        'constraints' => [
            new Assert\NotBlank(
                message: 'Le mot de passe est obligatoire.'
            ),
            new Assert\Length(
                min: 8,
                max: 4096,
                minMessage: 'Votre mot de passe doit contenir au moins {{ limit }} caractères.',
                maxMessage: 'Votre mot de passe ne peut pas dépasser {{ limit }} caractères.'
            ),
            new Assert\Regex(
                pattern: '/[A-Z]/',
                message: 'Votre mot de passe doit contenir au moins une majuscule.'
            ),
            new Assert\Regex(
                pattern: '/[a-z]/',
                message: 'Votre mot de passe doit contenir au moins une minuscule.'
            ),
            new Assert\Regex(
                pattern: '/[0-9]/',
                message: 'Votre mot de passe doit contenir au moins un chiffre.'
            ),
            new Assert\Regex(
                pattern: '/[^a-zA-Z0-9]/',
                message: 'Votre mot de passe doit contenir au moins un caractère spécial.'
            ),
        ],
    ])
    ->add('submit', SubmitType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
