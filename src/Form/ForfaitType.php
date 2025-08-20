<?php

namespace App\Form;

use App\Entity\Forfait;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ForfaitType extends AbstractType
{public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('nom', null, [
            'label' => 'Nom du forfait',
            'required' => false,
            'attr' => ['class' => 'form-control'],
        ])
        ->add('dureeMois', null, [
            'label' => 'Durée (en mois)',
            'required' => false,
            'attr' => ['class' => 'form-control'],
        ])
        ->add('prix', null, [
            'label' => 'Prix DT',
            'required' => false,
            'attr' => ['class' => 'form-control'],
        ])
        ->add('description', null, [
            'label' => 'Description',
            'required' => false,
            'attr' => ['class' => 'form-control'],
        ]);
}



    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Forfait::class,
        ]);
    }
}
