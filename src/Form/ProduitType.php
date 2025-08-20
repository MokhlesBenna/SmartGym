<?php
namespace App\Form;

use App\Entity\Produit;
// Removed use App\Entity\Abonne;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
// Removed use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;

class ProduitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du produit',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('prixAchat', NumberType::class, [
                'label' => 'Prix d\'achat',
                'attr' => ['class' => 'form-control', 'step' => '0.01'],
                'required' => true,
            ])
            ->add('prixVente', NumberType::class, [
                'label' => 'Prix de vente',
                'attr' => ['class' => 'form-control', 'step' => '0.01'],
                'required' => true,
            ])
            ->add('categorie', TextType::class, [
                'label' => 'Catégorie',
                'attr' => ['class' => 'form-control'],
                'required' => true,
            ])
            ->add('description', TextType::class, [
                'label' => 'Description',
                'attr' => ['class' => 'form-control'],
                'required' => false,
            ]);
            // Removed 'abonne' field entirely
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produit::class,
        ]);
    }
}
