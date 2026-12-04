<?php

declare(strict_types=1);

namespace App\Content;

final class SiteContentCatalog
{
    /**
     * Structure des textes gérés depuis l’administration.
     * Les valeurs sont vides : les administrateurs les renseignent en base.
     *
     * @return list<array{0: string, 1: string, 2: string}>
     */
    public static function settings(): array
    {
        return [
            ['address', 'Adresse', ''],
            ['postal_box', 'Boîte postale', ''],
            ['city', 'Ville', ''],
            ['phones', 'Téléphones (une ligne par numéro)', ''],
            ['email', 'Courriel public', ''],
            ['hours', 'Horaires d’accueil', ''],
            ['notification_email', 'Courriel de notification interne', ''],
            ['map_query', 'Recherche du plan d’accès', ''],
            ['home_title', 'Accueil — titre', ''],
            ['home_lead', 'Accueil — texte d’introduction', ''],
            ['contact_subjects', 'Formulaire — objets proposés (une ligne par objet)', "Demande d’information\nCoopération\nPresse\nAutre"],
            ['legal_notice', 'Mentions légales', ''],
            ['privacy_notice', 'Confidentialité', ''],
        ];
    }
}
