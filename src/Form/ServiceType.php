<?php

namespace App\Form;

use App\Entity\Service;
use App\Entity\Reservation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class ServiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('price')
            ->add('description')
            ->add('category', ChoiceType::class, [
                'choices' => [
                    'Wellness' => 'SPA',
                    'Food & Drink' => 'RESTAURANT',
                    'Cleaning' => 'LAUNDRY',
                    'Transport' => 'SHUTTLE',
                ],
            ])
            // ->add('servtime')
            // Replace the old ->add('servtime') with these:
            ->add('day_of_week', ChoiceType::class, [
                'choices' => [
                    'Monday' => 'Monday',
                    'Tuesday' => 'Tuesday',
                    'Wednesday' => 'Wednesday',
                    'Thursday' => 'Thursday',
                    'Friday' => 'Friday',
                    'Saturday' => 'Saturday',
                    'Sunday' => 'Sunday'
                ],
                'mapped' => false, // This field does not exist in the Entity
                'label' => 'Day'
            ])
            ->add('start_time', TimeType::class, [
                'widget' => 'single_text',
                'mapped' => false, // This field does not exist in the Entity
                'label' => 'From'
            ])
            ->add('end_time', TimeType::class, [
                'widget' => 'single_text',
                'mapped' => false, // This field does not exist in the Entity
                'label' => 'To'
            ])
            ->add('location')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Service::class,
        ]);
    }
}
