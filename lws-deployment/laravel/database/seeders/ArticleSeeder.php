<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        Article::create([
            'title' => 'Bienvenue sur le site officiel de la Mairie d\'ORODARA',
            'excerpt' => 'Nous sommes heureux de vous présenter le nouveau site web officiel de la commune d\'ORODARA.',
            'content' => '<p>La Mairie d\'ORODARA est fière de vous présenter son nouveau site web officiel. Ce site a été développé pour faciliter vos démarches administratives et améliorer la communication entre la mairie et les citoyens.</p><p>Vous pouvez désormais effectuer vos demandes d\'actes de naissance en ligne, consulter les actualités de la commune, et accéder aux offres d\'emploi et appels d\'offres.</p><p>N\'hésitez pas à explorer toutes les fonctionnalités que nous mettons à votre disposition.</p>',
            'category' => 'Annonce',
            'status' => 'published',
            'published_at' => now(),
            'author_id' => $admin->id,
        ]);

        Article::create([
            'title' => 'Journée de salubrité publique le 25 octobre',
            'excerpt' => 'La mairie organise une grande journée de salubrité publique le 25 octobre prochain.',
            'content' => '<p>Dans le cadre de son programme d\'assainissement et d\'embellissement de la ville, la Mairie d\'ORODARA organise une journée de salubrité publique le samedi 25 octobre 2025.</p><p>Tous les citoyens sont invités à participer à cette action citoyenne qui vise à rendre notre commune plus propre et plus agréable à vivre.</p><p>Rendez-vous à 7h00 devant la mairie avec vos outils (pelles, râteaux, brouettes).</p><p>Ensemble, faisons d\'ORODARA une ville propre !</p>',
            'category' => 'Événement',
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'author_id' => $admin->id,
        ]);

        Article::create([
            'title' => 'Nouvelles mesures pour la gestion des déchets',
            'excerpt' => 'De nouvelles mesures entrent en vigueur pour améliorer la gestion des déchets dans la commune.',
            'content' => '<p>À compter du 1er novembre 2025, de nouvelles mesures de gestion des déchets entreront en vigueur dans la commune d\'ORODARA.</p><p>Ces mesures incluent :</p><ul><li>La mise en place de nouveaux points de collecte</li><li>Un calendrier de ramassage optimisé</li><li>Des sanctions pour les contrevenants</li></ul><p>Des agents de la mairie passeront dans les quartiers pour informer les populations et distribuer les calendriers de collecte.</p>',
            'category' => 'Annonce',
            'status' => 'published',
            'published_at' => now()->subDays(5),
            'author_id' => $admin->id,
        ]);
    }
}

