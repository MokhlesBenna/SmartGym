<?php

namespace App\Form;

use App\Entity\Abonne;
use App\Entity\Forfait;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Security;

class AbonneType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var Security|null $security */
        $security = $options['security'] ?? null;

        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('sexe', ChoiceType::class, [
                'label' => 'Sexe',
                'choices' => [
                    'Homme' => 'homme',
                    'Femme' => 'femme',
                ],
                'required' => false,
                'attr' => ['class' => 'form-control'],
                'placeholder' => 'Sélectionnez le sexe',
            ])
            ->add('dateNaissance', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'required' => false,           // <--- autorise champ vide
                'empty_data' => null,          // <--- vide = null (évite erreur)
                'attr' => ['class' => 'form-control'],
            ])
            ->add('sport', TextType::class, [
                'label' => 'Sport',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('remarquesSante', TextareaType::class, [
                'label' => 'Remarques santé',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 3],
            ])
            ->add('dateInscription', DateType::class, [
                'label' => "Date d'inscription",
                'widget' => 'single_text',
                'required' => false,          // <--- autorise champ vide
                'empty_data' => null,         // <--- vide = null
                'attr' => ['class' => 'form-control'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Actif' => 'actif',
                    'Inactif' => 'inactif',
                    'Suspendu' => 'suspendu',
                ],
                'required' => true,
                'placeholder' => 'Sélectionnez un statut',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('forfait', EntityType::class, [
                'class' => Forfait::class,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir un forfait',
                'required' => true,
                'attr' => ['class' => 'form-control'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Abonne::class,
            'security' => null,
        ]);
    }
}
