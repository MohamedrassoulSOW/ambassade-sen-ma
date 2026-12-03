<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\DerogationRequest;
use App\Enum\DerogationKind;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\IsTrue;

final class DerogationRequestType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('kind', ChoiceType::class, [
                'label' => 'Type de demande',
                'choices' => [
                    'Première demande' => DerogationKind::First,
                    'Renouvellement' => DerogationKind::Renewal,
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'attr' => ['autocomplete' => 'family-name'],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'attr' => ['autocomplete' => 'given-name'],
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Date de naissance',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse électronique',
                'attr' => ['autocomplete' => 'email'],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Téléphone',
                'attr' => ['autocomplete' => 'tel'],
            ])
            ->add('passportNumber', TextType::class, [
                'label' => 'Numéro de passeport',
            ])
            ->add('city', TextType::class, [
                'label' => 'Ville de résidence au Maroc',
                'attr' => ['autocomplete' => 'address-level2'],
            ])
            ->add('institution', TextType::class, [
                'label' => 'Établissement',
            ])
            ->add('program', TextType::class, [
                'label' => 'Filière ou diplôme préparé',
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Situation',
                'attr' => ['rows' => 6, 'maxlength' => 3000],
                'help' => 'Indiquez l’année d’études et la raison de la demande. 20 caractères au moins.',
            ])
            ->add('passportIdentityFile', FileType::class, [
                'label' => 'Passeport, page d’identité',
                'mapped' => false,
                'help' => 'PDF, JPEG, PNG ou WebP, 8 Mo au plus.',
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('passportEntryFile', FileType::class, [
                'label' => 'Passeport, tampon d’entrée au Maroc',
                'mapped' => false,
                'help' => 'La page du passeport qui porte le tampon d’entrée. PDF, JPEG, PNG ou WebP, 8 Mo au plus.',
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('enrollmentFile', FileType::class, [
                'label' => 'Certificat d’inscription',
                'mapped' => false,
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('leaseFile', FileType::class, [
                'label' => 'Contrat de bail',
                'mapped' => false,
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('supportLetterFile', FileType::class, [
                'label' => 'Lettre de prise en charge',
                'mapped' => false,
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('consent', CheckboxType::class, [
                'label' => 'J’accepte que l’Ambassade utilise ces informations et ces pièces uniquement pour instruire cette demande de dérogation.',
                'mapped' => false,
                'constraints' => [
                    new IsTrue(message: 'L’accord est nécessaire pour déposer la demande.'),
                ],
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

    private function fileConstraint(): File
    {
        return new File(
            maxSize: '8M',
            mimeTypes: ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'],
            mimeTypesMessage: 'Le fichier doit être un PDF, un JPEG, un PNG ou un WebP.',
        );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DerogationRequest::class,
            'csrf_token_id' => 'derogation',
        ]);
    }
}
