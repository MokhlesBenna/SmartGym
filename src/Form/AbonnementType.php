<?php

namespace App\Form;

use App\Entity\Abonnement;
use App\Entity\Forfait;
use App\Entity\Abonne;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AbonnementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('prix', MoneyType::class, [
                'label' => 'Prix',
                'required' => true,
                'currency' => 'TND',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('dureeJours', IntegerType::class, [
                'label' => 'Durée (jours)',
                'required' => true,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('description', TextType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('forfait', EntityType::class, [
                'class' => Forfait::class,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir un forfait',
                'required' => true,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('abonne', EntityType::class, [
                'class' => Abonne::class,
                'choice_label' => function ($abonne) {
                    // Par exemple afficher : "Nom Prénom"
                    return $abonne->getNom() . ' ' . $abonne->getPrenom();
                },
                'placeholder' => 'Choisir un abonné',
                'required' => true,
                'attr' => ['class' => 'form-control'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Abonnement::class,
        ]);
    }
}
