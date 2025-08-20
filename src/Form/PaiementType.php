<?php

namespace App\Form;

use App\Entity\Abonne;
use App\Entity\Abonnement;
use App\Entity\Paiement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
class PaiementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('datePaiement', null, [
                'widget' => 'single_text',
                'label' => 'Date du paiement',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('montant', null, [
                'label' => 'Montant DT',
                'attr' => ['class' => 'form-control'],
            ])
           ->add('methode', ChoiceType::class, [
    'label' => 'Méthode de paiement',
    'choices' => [
        'Liquide' => 'Liquide',
        'Card' => 'Card',
        'Virement' => 'Virement',
    ],
    'placeholder' => 'Sélectionnez une méthode',
    'attr' => ['class' => 'form-select'],
])
            ->add('abonne', EntityType::class, [
                'class' => Abonne::class,
                'choice_label' => function ($abonne) {
                    return $abonne->getNom() . ' ' . $abonne->getPrenom() ?? 'Abonné #' . $abonne->getId();
                },
                'label' => 'Abonné',
                'attr' => ['class' => 'form-select'],
                'placeholder' => 'Sélectionnez un abonné',
            ])
            ->add('abonnement', EntityType::class, [
                'class' => Abonnement::class,
                'choice_label' => function ($abonnement) {
                    return $abonnement->getNom() ?? 'Abonnement #' . $abonnement->getId();
                },
                'label' => 'Abonnement',
                'attr' => ['class' => 'form-select'],
                'placeholder' => 'Sélectionnez un abonnement',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Paiement::class,
        ]);
    }
}
