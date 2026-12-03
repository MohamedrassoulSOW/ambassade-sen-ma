<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Appointment;
use App\Entity\TimeSlot;
use App\Service\FrenchDate;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AppointmentRequestType extends AbstractType
{
    public function __construct(private readonly FrenchDate $dates)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('slot', EntityType::class, [
                'class' => TimeSlot::class,
                'choices' => $options['slots'],
                'label' => 'Créneau disponible',
                'placeholder' => 'Choisissez un créneau',
                'group_by' => function (TimeSlot $slot): string {
                    $start = $slot->getStartsAt();

                    return $start !== null ? $this->dates->day($start) : 'Date à confirmer';
                },
                'choice_label' => function (TimeSlot $slot): string {
                    $start = $slot->getStartsAt();
                    $end = $slot->getEndsAt();
                    if ($start === null || $end === null) {
                        return 'Créneau';
                    }

                    return $start->format('H:i').' – '.$end->format('H:i');
                },
            ])
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'attr' => ['autocomplete' => 'given-name'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'attr' => ['autocomplete' => 'family-name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse électronique',
                'attr' => ['autocomplete' => 'email'],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Téléphone',
                'attr' => ['autocomplete' => 'tel'],
            ])
            ->add('complement', TextareaType::class, [
                'label' => 'Information utile à la préparation du rendez-vous',
                'required' => false,
                'help' => 'N’indiquez pas de numéro de passeport ni de document d’identité. 500 caractères au plus.',
                'attr' => ['rows' => 4, 'maxlength' => 500],
            ])
            ->add('privacyAccepted', CheckboxType::class, [
                'label' => 'J’ai lu la notice de confidentialité et j’accepte l’utilisation de ces informations pour traiter uniquement cette demande de rendez-vous.',
            ])
            ->add('website', TextType::class, [
                'mapped' => false,
                'required' => false,
                'label' => 'Site web',
                'attr' => ['tabindex' => -1, 'autocomplete' => 'off', 'class' => 'hp-field'],
                'row_attr' => ['class' => 'hp-field', 'aria-hidden' => 'true'],
            ])
            ->add('startedAt', HiddenType::class, [
                'mapped' => false,
                'data' => time(),
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
            'csrf_token_id' => 'submit',
        ]);
        $resolver->setRequired('slots');
        $resolver->setAllowedTypes('slots', 'array');
    }
}
