<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ContactMessage;
use App\Service\SiteSettings;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ContactRequestType extends AbstractType
{
    public function __construct(private readonly SiteSettings $settings)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $subjects = [];
        foreach (preg_split('/\R/u', $this->settings->get('contact_subjects')) ?: [] as $subject) {
            $subject = trim($subject);
            if ($subject !== '') {
                $subjects[$subject] = $subject;
            }
        }
        if ($subjects === []) {
            $subjects = ['Demande d’information' => 'Demande d’information', 'Autre' => 'Autre'];
        }

        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom',
                'attr' => ['autocomplete' => 'name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse électronique',
                'attr' => ['autocomplete' => 'email'],
            ])
            ->add('subject', ChoiceType::class, [
                'label' => 'Objet',
                'placeholder' => 'Choisissez un objet',
                'choices' => $subjects,
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'attr' => ['rows' => 6, 'maxlength' => 3000],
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
            'data_class' => ContactMessage::class,
            'csrf_token_id' => 'submit',
        ]);
    }
}
