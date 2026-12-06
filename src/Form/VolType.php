<?php

namespace App\Form;

use App\Entity\Avion;
use App\Entity\Compagnie;
use App\Entity\Vol;
use App\Enum\StatutAvion;
use App\Repository\AvionRepository;
use App\Repository\CompagnieRepository;
use App\Repository\VolRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VolType extends AbstractType
{
    public function __construct(private VolRepository $volRepository)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $vol = $options['data'] ?? null; // le vol en cours d'édition (vide à la création)

        $builder
            ->add('numeroVol', TextType::class, [
                'label' => 'Numéro de vol',
                'help' => 'Exemple : TU712 (mis en majuscules automatiquement).',
                'attr' => ['maxlength' => 10],
            ])
            ->add('compagnie', EntityType::class, [
                'class' => Compagnie::class,
                'choice_label' => 'nom',
                'placeholder' => 'Choisir une compagnie',
                'label' => 'Compagnie',
                'query_builder' => fn (CompagnieRepository $repo) => $repo->createQueryBuilder('c')->orderBy('c.nom', 'ASC'),
            ])
            // Avions ACTIFS uniquement (R1), regroupés par compagnie.
            // En modification, l'avion actuel reste proposé même s'il n'est plus actif.
            ->add('avion', EntityType::class, [
                'class' => Avion::class,
                'label' => 'Avion',
                'placeholder' => 'Choisir un avion',
                'group_by' => 'compagnie.nom',
                'choice_label' => fn (Avion $a) => $a->getImmatriculation() . ' : ' . $a->getModele() . ' (' . $a->getCapacite() . ' places)',
                'query_builder' => function (AvionRepository $repo) use ($vol) {
                    $qb = $repo->createQueryBuilder('a')
                        ->innerJoin('a.compagnie', 'c')->addSelect('c')
                        ->where('a.statut = :actif')
                        ->setParameter('actif', StatutAvion::Actif->value);

                    if ($vol instanceof Vol && $vol->getAvion() !== null) {
                        $qb->orWhere('a.id = :courant')->setParameter('courant', $vol->getAvion()->getId());
                    }

                    return $qb->orderBy('c.nom', 'ASC')->addOrderBy('a.immatriculation', 'ASC');
                },
            ])
            ->add('destination', TextType::class, ['label' => 'Destination'])
            ->add('dateDepart', DateTimeType::class, [
                'label' => 'Date et heure de départ',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            // Avant validation : "tu712 " devient "TU712"
            ->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
                $data = $event->getData();
                if (is_array($data) && isset($data['numeroVol'])) {
                    $data['numeroVol'] = strtoupper(trim((string) $data['numeroVol']));
                    $event->setData($data);
                }
            })
            // Après soumission : règle R4 (a besoin de la base de données)
            ->addEventListener(FormEvents::POST_SUBMIT, [$this, 'verifierDisponibiliteAvion'])
        ;
    }

    public function verifierDisponibiliteAvion(FormEvent $event): void
    {
        $form = $event->getForm();
        $vol = $event->getData();

        if (!$vol instanceof Vol || !$form->isSynchronized() || $vol->getAvion() === null || $vol->getDateDepart() === null) {
            return;
        }

        $conflit = $this->volRepository->avionOccupe($vol->getAvion(), $vol->getDateDepart(), $vol->getId());

        if ($conflit !== null) {
            $form->get('avion')->addError(new FormError(sprintf(
                'Cet avion a déjà le vol %s le %s : deux vols du même avion doivent être espacés d\'au moins 3 heures.',
                $conflit->getNumeroVol(),
                $conflit->getDateDepart()->format('d/m/Y à H:i')
            )));
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Vol::class,
        ]);
    }
}
