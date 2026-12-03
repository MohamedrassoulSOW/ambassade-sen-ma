<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\DiplomaRequest;
use App\Enum\DiplomaLevel;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\IsTrue;

final class DiplomaRequestType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('level', ChoiceType::class, [
                'label' => 'Niveau du diplôme',
                'choices' => [
                    'Baccalauréat' => DiplomaLevel::Baccalaureate,
                    'Licence' => DiplomaLevel::Licence,
                    'Master' => DiplomaLevel::Master,
                    'Doctorat' => DiplomaLevel::Doctorate,
                    'Autre diplôme' => DiplomaLevel::Other,
                ],
            ])
            ->add('diplomaTitle', TextType::class, [
                'label' => 'Intitulé du diplôme',
            ])
            ->add('institution', TextType::class, [
                'label' => 'Établissement de délivrance',
            ])
            ->add('awardedYear', IntegerType::class, [
                'label' => 'Année d’obtention',
                'attr' => ['min' => 1950, 'max' => 2030],
            ])
            ->add('country', TextType::class, [
                'label' => 'Pays de délivrance',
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
            ->add('message', TextareaType::class, [
                'label' => 'Demande',
                'attr' => ['rows' => 6, 'maxlength' => 3000],
                'help' => 'Précisez le diplôme et l’usage de l’authentification. 20 caractères au moins.',
            ])
            ->add('diplomaFile', FileType::class, [
                'label' => 'Document à authentifier',
                'mapped' => false,
                'help' => 'Le diplôme ou l’attestation. PDF, JPEG, PNG ou WebP, 8 Mo au plus.',
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('passportFile', FileType::class, [
                'label' => 'Passeport',
                'mapped' => false,
                'help' => 'La page d’identité du passeport. PDF, JPEG, PNG ou WebP, 8 Mo au plus.',
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('consularCardFile', FileType::class, [
                'label' => 'Carte consulaire',
                'mapped' => false,
                'help' => 'PDF, JPEG, PNG ou WebP, 8 Mo au plus.',
                'constraints' => [$this->fileConstraint()],
            ])
            ->add('consent', CheckboxType::class, [
                'label' => 'J’accepte que l’Ambassade utilise ces informations et ces pièces uniquement pour instruire cette demande d’authentification.',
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
            'data_class' => DiplomaRequest::class,
            'csrf_token_id' => 'diploma',
        ]);
    }
}
