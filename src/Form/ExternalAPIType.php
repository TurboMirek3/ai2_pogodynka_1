<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class ExternalAPIType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('latitude', NumberType::class, [
                'label' => 'Szerokość geograficzna (latitude)',
                'scale' => 6,
            ])
            ->add('longitude', NumberType::class, [
                'label' => 'Długość geograficzna (longitude)',
                'scale' => 6,
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Pobierz prognozę',
            ])
        ;
    }
}
