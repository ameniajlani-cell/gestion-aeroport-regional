<?php

namespace App\Form;

use App\Entity\Avion;
use App\Entity\Compagnie;
use App\Enum\StatutAvion;
use App\Repository\CompagnieRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AvionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Liste déroulante alimentée par la table compagnie, triée par nom
            ->add('compagnie', EntityType::class, [
                'class' => Compagnie::class,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir une compagnie',
                'label' => 'Compagnie',
                'query_builder' => fn (CompagnieRepository $repo) => $repo->createQueryBuilder('c')->orderBy('c.nom', 'ASC'),
            ])
            ->add('immatriculation', TextType::class, [
                'label' => 'Immatriculation',
                'help' => 'Exemple : TS-IOA',
                'attr' => ['maxlength' => 20],
            ])
            ->add('modele', TextType::class, ['label' => 'Modèle'])
            ->add('capacite', IntegerType::class, ['label' => 'Capacité (nombre de sièges)'])
            // Liste déroulante alimentée par l'énumération StatutAvion
            ->add('statut', EnumType::class, [
                'class' => StatutAvion::class,
                'label' => 'Statut',
                'choice_label' => fn (StatutAvion $statut) => $statut->label(),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Avion::class,
        ]);
    }
}
