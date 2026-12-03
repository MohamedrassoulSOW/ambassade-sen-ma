<?php

declare(strict_types=1);

namespace App\Enum;

enum DerogationDocumentKind: string
{
    case PassportIdentity = 'passeport_identite';
    case PassportEntry = 'passeport_entree';
    case Enrollment = 'certificat_inscription';
    case Lease = 'contrat_bail';
    case SupportLetter = 'lettre_prise_en_charge';

    public function label(): string
    {
        return match ($this) {
            self::PassportIdentity => 'Passeport, page d’identité',
            self::PassportEntry => 'Passeport, tampon d’entrée au Maroc',
            self::Enrollment => 'Certificat d’inscription',
            self::Lease => 'Contrat de bail',
            self::SupportLetter => 'Lettre de prise en charge',
        };
    }
}
