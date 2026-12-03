<?php

declare(strict_types=1);

namespace App\Content;

final class SiteContentCatalog
{
    /** @return list<array{0: string, 1: string, 2: string}> */
    public static function settings(): array
    {
        return [
            ['home_title', 'Accueil — titre', 'L’Ambassade du Sénégal au Royaume du Maroc'],
            ['home_lead', 'Accueil — texte d’introduction', 'Retrouvez les informations de la mission diplomatique de la République du Sénégal à Rabat.'],
            ['contact_subjects', 'Formulaire — objets proposés (une ligne par objet)', "Demande d’information\nCoopération\nPresse\nAutre"],
            ['legal_notice', 'Mentions légales', "Ce texte doit être complété et approuvé par l’Ambassade avant la mise en ligne officielle.\n\nÉditeur : Ambassade de la République du Sénégal au Royaume du Maroc.\n\nLe directeur de la publication sera désigné par l’Ambassade.\n\nLe lieu d’hébergement, le prestataire et la juridiction des données seront indiqués dans la décision d’hébergement.\n\nLes textes, marques et visuels officiels restent la propriété de leurs titulaires."],
            ['privacy_notice', 'Confidentialité', "Cette notice décrit le fonctionnement de la version actuelle. Les finalités, bases légales, durées de conservation et modalités d’exercice des droits doivent être validées par l’Ambassade avant la mise en production.\n\nLe formulaire de contact collecte le nom, l’adresse électronique, l’objet et le message, afin de répondre à une question adressée à l’Ambassade.\n\nLe formulaire de dérogation pour titre de séjour étudiant collecte l’identité, les coordonnées, les informations d’études et les pièces jointes, afin d’instruire la demande.\n\nLe formulaire d’authentification des diplômes collecte l’identité, les coordonnées, les informations du diplôme et les pièces jointes, afin d’instruire la demande.\n\nUn cookie de session est utilisé lorsqu’il est nécessaire au formulaire ou à la connexion des agents. Aucun traceur de mesure d’audience n’est déposé dans cette version.\n\nLes demandes relatives aux données personnelles sont à adresser au poste.\n\nLes connexions des agents et les changements de statut de publication sont journalisés sans conserver le contenu des messages."],
        ];
    }
}
