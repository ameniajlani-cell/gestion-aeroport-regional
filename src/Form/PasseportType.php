<?php

namespace App\Form;

use App\Entity\Passeport;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Formulaire "intégré" : il n'a pas de page à lui, il s'affiche à l'intérieur du formulaire Passager.
class PasseportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numero', TextType::class, [
                'label' => 'Numéro de passeport',
                'help' => 'Mis en majuscules automatiquement.',
                'attr' => ['maxlength' => 20],
            ])
            ->add('paysEmission', TextType::class, ['label' => 'Pays d\'émission'])
            ->add('dateExpiration', DateType::class, [
                'label' => 'Date d\'expiration',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
                $data = $event->getData();
                if (is_array($data) && isset($data['numero'])) {
                    $data['numero'] = strtoupper(trim((string) $data['numero']));
                    $event->setData($data);
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Passeport::class,
        ]);
    }
}
