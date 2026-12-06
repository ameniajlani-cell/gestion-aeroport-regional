<?php

namespace App\Form;

use App\Entity\Compagnie;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CompagnieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['label' => 'Nom de la compagnie'])
            ->add('codeIata', TextType::class, [
                'label' => 'Code IATA',
                'help' => '2 caractères, par exemple TU ou AF (mis en majuscules automatiquement).',
                'attr' => ['maxlength' => 2],
            ])
            ->add('pays', TextType::class, ['label' => 'Pays'])
            // Avant la validation : "tu " devient "TU"
            ->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
                $data = $event->getData();
                if (is_array($data) && isset($data['codeIata'])) {
                    $data['codeIata'] = strtoupper(trim((string) $data['codeIata']));
                    $event->setData($data);
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Compagnie::class,
        ]);
    }
}
