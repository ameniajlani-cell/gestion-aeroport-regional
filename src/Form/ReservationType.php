<?php

namespace App\Form;

use App\Entity\Passager;
use App\Entity\Reservation;
use App\Repository\PassagerRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Le vol n'est PAS un champ du formulaire : le contrôleur l'affecte à la réservation avant la validation.
class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('passager', EntityType::class, [
                'class' => Passager::class,
                'label' => 'Passager',
                'placeholder' => 'Choisir un passager',
                'choice_label' => fn (Passager $p) => $p->getPrenom() . ' ' . $p->getNom(),
                'query_builder' => fn (PassagerRepository $repo) => $repo->createQueryBuilder('p')
                    ->orderBy('p.nom', 'ASC')
                    ->addOrderBy('p.prenom', 'ASC'),
            ])
            ->add('siege', IntegerType::class, ['label' => 'N° de siège'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
