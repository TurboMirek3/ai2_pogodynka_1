<?php
namespace App\Form;

use App\Entity\Measurementt;
use App\Entity\Location;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;

class MeasurementtType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => fn(Location $l) => sprintf('%s, %s', $l->getCity(), $l->getCountry()),
                'placeholder' => 'Select location',
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text',
            ])
            ->add('celsius', IntegerType::class, [
                'label' => 'Temperature (°C)',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Measurementt::class,
        ]);
    }
}

