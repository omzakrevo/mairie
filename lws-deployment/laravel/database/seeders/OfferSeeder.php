<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\User;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        Offer::create([
            'title' => 'Recrutement de deux (02) agents de voirie',
            'type' => 'emploi',
            'description' => '<p>La Mairie d\'ORODARA recrute deux (02) agents de voirie pour renforcer son équipe de nettoyage et d\'entretien de la commune.</p><p><strong>Profil recherché :</strong></p><ul><li>Niveau CEPE minimum</li><li>Âge : 20 à 40 ans</li><li>Résider à ORODARA</li><li>Bonne condition physique</li></ul><p><strong>Dossier de candidature :</strong></p><ul><li>Lettre de motivation</li><li>CV</li><li>Copie CNI</li><li>Certificat de résidence</li></ul>',
            'reference' => 'RH-2025-001',
            'deadline' => now()->addDays(30),
            'status' => 'published',
            'published_at' => now(),
            'created_by' => $admin->id,
        ]);

        Offer::create([
            'title' => 'Appel d\'offres pour la construction d\'un marché municipal',
            'type' => 'appel_offre',
            'description' => '<p>La Mairie d\'ORODARA lance un appel d\'offres ouvert pour la construction d\'un marché municipal dans le secteur 3.</p><p><strong>Objet :</strong> Construction d\'un marché municipal de 50 boutiques</p><p><strong>Budget prévisionnel :</strong> 150 000 000 FCFA</p><p><strong>Délai d\'exécution :</strong> 12 mois</p><p>Les entreprises intéressées peuvent retirer le dossier d\'appel d\'offres au secrétariat de la mairie contre paiement de 50 000 FCFA non remboursables.</p>',
            'reference' => 'AO-2025-003',
            'deadline' => now()->addDays(45),
            'status' => 'published',
            'published_at' => now()->subDays(3),
            'created_by' => $admin->id,
        ]);

        Offer::create([
            'title' => 'Marché public pour la fourniture de matériel informatique',
            'type' => 'marche_public',
            'description' => '<p>La Mairie d\'ORODARA lance un marché public pour la fourniture de matériel informatique.</p><p><strong>Lot unique comprenant :</strong></p><ul><li>05 ordinateurs de bureau</li><li>03 ordinateurs portables</li><li>02 imprimantes multifonctions</li><li>Accessoires divers</li></ul><p><strong>Budget :</strong> 5 000 000 FCFA TTC</p><p>Le cahier des charges est disponible à la mairie.</p>',
            'reference' => 'MP-2025-007',
            'deadline' => now()->addDays(20),
            'status' => 'published',
            'published_at' => now()->subDay(),
            'created_by' => $admin->id,
        ]);
    }
}

