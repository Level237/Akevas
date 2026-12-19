<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly CatalogApiService $catalog,
    ) {}

    public function contact(): View
    {
        return view('modules.client.pages.contact', [
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required' => 'Veuillez renseigner votre nom.',
            'email.required' => 'Veuillez renseigner votre adresse email.',
            'subject.required' => 'Veuillez indiquer le sujet de votre demande.',
            'message.min' => 'Votre message doit contenir au moins 10 caractères.',
        ]);

        Log::info('Client contact message received', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
        ]);

        return redirect()->route('client.contact')
            ->with('success', 'Merci de nous avoir contactés. Notre équipe reviendra vers vous rapidement.');
    }

    public function legalTerms(): View
    {
        return view('modules.client.pages.legal', [
            'pageTitle' => 'Mentions légales — AKEVAS',
            'heading' => 'Termes légaux',
            'updatedAt' => 'TEMER BTP SARL · Douala, Cameroun',
            'intro' => 'Ces Termes légaux définissent les responsabilités légales et les obligations de TEMER BTP SARL, opérant sous la marque AKEVAS, et de ses utilisateurs (clients, vendeurs et livreurs). En utilisant les services de la plateforme AKEVAS, vous acceptez de vous conformer aux présentes conditions légales.',
            'sections' => [
                [
                    'id' => 'propriete',
                    'title' => '1. Propriété intellectuelle',
                    'body' => [
                        'Tous les éléments présents sur la plateforme AKEVAS, y compris les textes, images, logos, graphismes, icônes et interfaces, sont la propriété exclusive de TEMER BTP SARL ou de ses partenaires affiliés. Toute reproduction, modification ou distribution sans autorisation écrite préalable est interdite.',
                        'Le nom « AKEVAS », ainsi que les logos et marques associées, sont des marques de TEMER BTP SARL.',
                    ],
                ],
                [
                    'id' => 'limitation',
                    'title' => '2. Limitation de responsabilité',
                    'body' => [
                        'AKEVAS met à disposition une marketplace facilitant la création de boutiques en ligne pour les vendeurs et permettant aux clients d\'acheter des produits au Cameroun. AKEVAS ne peut être tenu responsable des dommages directs ou indirects liés à une utilisation incorrecte ou illégale des services.',
                    ],
                ],
                [
                    'id' => 'protection',
                    'title' => '3. Protection des données',
                    'body' => [
                        'Les données collectées sont traitées conformément à notre Politique de confidentialité, dans le respect des droits d\'accès, de rectification et de suppression de chaque utilisateur.',
                    ],
                ],
                [
                    'id' => 'juridiction',
                    'title' => '4. Juridiction applicable',
                    'body' => [
                        'Les présentes mentions légales sont régies par le droit en vigueur en République du Cameroun.',
                    ],
                ],
                [
                    'id' => 'litiges',
                    'title' => '5. Litiges et résolutions',
                    'body' => [
                        'En cas de litige, les parties s\'engagent à rechercher en priorité une solution amiable auprès du support client AKEVAS avant toute saisine judiciaire.',
                    ],
                ],
                [
                    'id' => 'droits',
                    'title' => '6. Droits et obligations',
                    'body' => [
                        'Chaque utilisateur s\'engage à fournir des informations exactes et à respecter les autres utilisateurs ainsi que la réglementation en vigueur.',
                    ],
                ],
                [
                    'id' => 'responsabilite',
                    'title' => '7. Responsabilité vendeurs',
                    'body' => [
                        'Les vendeurs sont responsables de l\'exactitude des descriptions, prix, stocks et conformité légale des articles proposés dans leurs boutiques.',
                    ],
                ],
                [
                    'id' => 'modifications',
                    'title' => '8. Modifications',
                    'body' => [
                        'TEMER BTP SARL se réserve le droit d\'actualiser les présents Termes légaux à tout moment. Les modifications prennent effet dès leur publication sur la plateforme.',
                    ],
                ],
                [
                    'id' => 'contact',
                    'title' => '9. Contact',
                    'body' => [
                        'Pour toute question relative aux présents Termes légaux, contactez-nous à support@akevas.com.',
                    ],
                ],
            ],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function privacyPolicy(): View
    {
        return view('modules.client.pages.legal', [
            'pageTitle' => 'Politique de confidentialité — AKEVAS',
            'heading' => 'Politique de confidentialité',
            'updatedAt' => 'Protection des données personnelles',
            'intro' => 'Chez AKEVAS, nous nous engageons à protéger la confidentialité et la sécurité de vos données personnelles. Cette politique décrit comment nous collectons, utilisons, partageons et protégeons vos informations lorsque vous utilisez notre site et nos applications.',
            'sections' => [
                [
                    'id' => 'collecte',
                    'title' => '1. Collecte des informations',
                    'body' => [
                        'Nous collectons les informations nécessaires à la gestion de votre compte et de vos commandes : nom, adresse email, numéro de téléphone, ville, quartier et historique de transactions.',
                    ],
                ],
                [
                    'id' => 'utilisation',
                    'title' => '2. Utilisation des informations',
                    'body' => [
                        'Vos données permettent de traiter vos commandes, coordonner les livraisons, vérifier vos paiements Mobile Money ou carte, et assurer le support client.',
                    ],
                ],
                [
                    'id' => 'partage',
                    'title' => '3. Partage des informations',
                    'body' => [
                        'Les informations strictement nécessaires à la livraison sont partagées avec le vendeur et le livreur concernés, ainsi qu\'avec nos prestataires de paiement sécurisé (My-CoolPay, Stripe). Nous ne vendons jamais vos données personnelles.',
                    ],
                ],
                [
                    'id' => 'securite',
                    'title' => '4. Sécurité des données',
                    'body' => [
                        'Nous mettons en œuvre des mesures techniques et organisationnelles appropriées (chiffrement des sessions, contrôle d\'accès strict, pièces d\'identité stockées en espace privé) pour protéger vos informations.',
                    ],
                ],
                [
                    'id' => 'conservation',
                    'title' => '5. Conservation des données',
                    'body' => [
                        'Vos données sont conservées uniquement pendant la durée nécessaire à la fourniture de nos services et au respect de nos obligations légales et comptables.',
                    ],
                ],
                [
                    'id' => 'droits',
                    'title' => '6. Droits des utilisateurs',
                    'body' => [
                        'Vous disposez d\'un droit d\'accès, de rectification et de suppression de vos données personnelles. Pour exercer ces droits, écrivez à notre équipe à l\'adresse temerprodesign@yahoo.fr.',
                    ],
                ],
                [
                    'id' => 'cookies',
                    'title' => '7. Cookies et suivi',
                    'body' => [
                        'Nous utilisons des cookies de session essentiels au fonctionnement du panier, de l\'authentification sécurisée et de la personnalisation de votre navigation.',
                    ],
                ],
                [
                    'id' => 'modifications',
                    'title' => '8. Modifications',
                    'body' => [
                        'Cette politique peut être mise à jour afin de refléter l\'évolution de nos services ou des exigences légales.',
                    ],
                ],
                [
                    'id' => 'contact',
                    'title' => '9. Contact',
                    'body' => [
                        'Pour toute question relative à la protection des données : temerprodesign@yahoo.fr ou support@akevas.com.',
                    ],
                ],
            ],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function termsOfUse(): View
    {
        return view('modules.client.pages.legal', [
            'pageTitle' => 'Conditions d\'utilisation — AKEVAS',
            'heading' => 'Conditions d\'utilisation',
            'updatedAt' => 'TEMER BTP SARL · Douala, Cameroun',
            'intro' => 'Les présentes Conditions d\'utilisation régissent l\'accès et l\'utilisation de la plateforme AKEVAS, exploitée par TEMER BTP SARL, basée à Douala au Cameroun. En accédant à nos services ou en créant un compte, vous acceptez les présentes Conditions.',
            'sections' => [
                [
                    'id' => 'definitions',
                    'title' => '1. Définition des termes',
                    'body' => [
                        'Client : utilisateur qui achète des produits vendus par les boutiques inscrites sur AKEVAS.',
                        'Vendeur : utilisateur qui propose à la vente des articles via sa boutique virtuelle.',
                        'Livreur : partenaire chargé de l\'acheminement des commandes achetées sur AKEVAS.',
                        'Plateforme : le site web et les applications mobiles exploités sous la marque AKEVAS.',
                    ],
                ],
                [
                    'id' => 'inscription',
                    'title' => '2. Inscription et éligibilité',
                    'body' => [
                        'Les utilisateurs doivent être âgés d\'au moins 15 ans et fournir des informations exactes et complètes lors de la création de leur compte.',
                        'Chaque utilisateur ne peut détenir qu\'un seul compte à la fois. Les comptes multiples peuvent être suspendus ou fusionnés.',
                    ],
                ],
                [
                    'id' => 'services',
                    'title' => '3. Accès aux services',
                    'body' => [
                        'AKEVAS s\'efforce de maintenir la plateforme accessible en permanence mais peut interrompre temporairement l\'accès pour maintenance ou mise à jour.',
                    ],
                ],
                [
                    'id' => 'obligations',
                    'title' => '4. Obligations des utilisateurs',
                    'body' => [
                        'Vous vous engagez à préserver la confidentialité de vos identifiants et à ne pas utiliser la plateforme à des fins frauduleuses ou contraires à la loi.',
                    ],
                ],
                [
                    'id' => 'confidentialite',
                    'title' => '5. Politique de confidentialité',
                    'body' => [
                        'L\'utilisation de vos données personnelles est encadrée par notre Politique de confidentialité, accessible depuis le pied de page.',
                    ],
                ],
                [
                    'id' => 'modifications',
                    'title' => '6. Modification des conditions',
                    'body' => [
                        'Nous nous réservons le droit de modifier les présentes Conditions d\'utilisation à tout moment. Votre utilisation continue de la plateforme vaut acceptation des conditions mises à jour.',
                    ],
                ],
                [
                    'id' => 'denonciation',
                    'title' => '7. Résiliation du compte',
                    'body' => [
                        'En cas de non-respect des présentes Conditions, AKEVAS peut suspendre ou résilier l\'accès au compte concerné. Vous pouvez également demander la clôture de votre compte auprès du support.',
                    ],
                ],
                [
                    'id' => 'contact',
                    'title' => '8. Contact et assistance',
                    'body' => [
                        'Pour toute demande d\'assistance : support@akevas.com.',
                    ],
                ],
            ],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }
}
