<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Notion;
use Illuminate\Database\Seeder;

class NotionSeeder extends Seeder
{
    /**
     * Notions de niveau collège par matière : nom, description, coefficient,
     * puis commentaire et sous-notions facultatifs.
     */
    private const PROGRAMME = [
        'Mathématiques' => [
            ['Fractions', 'Comprendre une fraction comme un partage, un quotient et un nombre.', 6, 'Revoir les tables de multiplication avant de commencer.', [
                ['Simplification de fractions', 'Réduire une fraction en divisant numérateur et dénominateur par un même nombre.', 4],
                ['Addition de fractions', 'Additionner et soustraire des fractions après mise au même dénominateur.', 5],
                ['Multiplication de fractions', 'Multiplier deux fractions et calculer la fraction d’une quantité.', 5],
            ]],
            ['Nombres relatifs', 'Comparer, additionner et multiplier des nombres positifs et négatifs.', 6, 'S’appuyer sur la droite graduée et les températures.', [
                ['Addition de nombres relatifs', 'Additionner et soustraire des nombres relatifs en appliquant la règle des signes.', 4],
                ['Produit de nombres relatifs', 'Déterminer le signe puis la valeur d’un produit ou d’un quotient.', 4],
            ]],
            ['Calcul littéral', 'Utiliser des lettres pour exprimer, développer et réduire une expression.', 8, null, [
                ['Développement', 'Transformer un produit en somme grâce à la distributivité simple et double.', 6],
                ['Factorisation', 'Transformer une somme en produit en repérant un facteur commun.', 7],
            ]],
            ['Équations du premier degré', 'Résoudre une équation à une inconnue et vérifier la solution obtenue.', 8, 'Insister sur la vérification du résultat.'],
            ['Proportionnalité', 'Reconnaître une situation de proportionnalité et calculer une quatrième proportionnelle.', 7, null, [
                ['Pourcentages', 'Calculer et appliquer un pourcentage, une augmentation ou une réduction.', 5],
            ]],
            ['Puissances', 'Calculer avec les puissances de 10 et utiliser l’écriture scientifique.', 5],
            ['Théorème de Pythagore', 'Calculer une longueur dans un triangle rectangle ou prouver qu’il est rectangle.', 7, 'Bien distinguer le théorème, sa réciproque et sa contraposée.'],
            ['Théorème de Thalès', 'Calculer des longueurs à partir de droites parallèles coupées par deux sécantes.', 7],
            ['Statistiques', 'Calculer et interpréter une moyenne, une médiane et une étendue.', 4],
            ['Probabilités', 'Calculer la probabilité d’un événement dans une expérience aléatoire simple.', 4],
        ],
        'Français' => [
            ['Accord du participe passé', 'Accorder le participe passé selon l’auxiliaire employé et la place du complément.', 8, 'Erreur fréquente : accord avec le sujet après « avoir ».', [
                ['Participe passé avec être', 'Accorder le participe passé avec le sujet du verbe.', 5],
                ['Participe passé avec avoir', 'Accorder avec le complément d’objet direct lorsqu’il est placé avant le verbe.', 7],
            ]],
            ['Temps de l’indicatif', 'Conjuguer et employer les principaux temps simples et composés de l’indicatif.', 7, null, [
                ['Imparfait et passé simple', 'Choisir entre la description à l’imparfait et l’action au passé simple.', 6],
                ['Temps composés', 'Former le passé composé et le plus-que-parfait pour exprimer l’antériorité.', 5],
            ]],
            ['Subjonctif présent', 'Former le subjonctif présent et l’employer après les verbes de volonté ou de doute.', 6],
            ['Fonctions dans la phrase', 'Identifier le sujet, les compléments d’objet et les compléments circonstanciels.', 6, 'Faire manipuler la phrase : déplacer, supprimer, remplacer.'],
            ['Propositions subordonnées', 'Distinguer les subordonnées relatives, conjonctives et circonstancielles.', 7],
            ['Homophones grammaticaux', 'Choisir la bonne orthographe entre a et à, ces et ses, ou et où.', 4, 'Prévoir de courts exercices réguliers.'],
            ['Figures de style', 'Reconnaître une comparaison, une métaphore, une personnification ou une hyperbole.', 5, null, [
                ['Comparaison et métaphore', 'Distinguer les deux images selon la présence d’un outil de comparaison.', 4],
            ]],
            ['Schéma narratif', 'Repérer les étapes d’un récit, de la situation initiale à la situation finale.', 5],
            ['Discours rapporté', 'Transformer des paroles du discours direct au discours indirect.', 6],
            ['Argumentation', 'Construire un paragraphe avec une thèse, un argument et un exemple.', 8, 'Travailler les connecteurs logiques en parallèle.'],
        ],
        'Histoire-Géographie' => [
            ['Révolution française', 'Expliquer les causes et les grandes étapes de la Révolution, de 1789 à 1799.', 8, 'Commencer par une frise chronologique.', [
                ['Société d’Ancien Régime', 'Décrire les trois ordres et les inégalités à la veille de 1789.', 5],
                ['Déclaration des droits de l’homme', 'Analyser les principes de liberté et d’égalité proclamés en août 1789.', 6],
            ]],
            ['Premier Empire', 'Comprendre le pouvoir de Napoléon Ier et les réformes qu’il met en place.', 5],
            ['Révolution industrielle', 'Décrire les transformations techniques, économiques et sociales du XIXe siècle.', 6],
            ['Première Guerre mondiale', 'Expliquer la guerre totale et ses conséquences pour les soldats et les civils.', 8, null, [
                ['Guerre de tranchées', 'Décrire les conditions de vie et de combat des soldats, à partir de Verdun.', 5],
            ]],
            ['Seconde Guerre mondiale', 'Situer les phases du conflit et comprendre la guerre d’anéantissement.', 9, 'Sujet sensible : préparer l’étude des documents.', [
                ['Régime de Vichy', 'Expliquer la collaboration de l’État français avec l’occupant.', 6],
                ['Résistance', 'Présenter les formes d’action de la Résistance et son unification.', 6],
            ]],
            ['Guerre froide', 'Comprendre l’affrontement des deux blocs à travers une crise comme celle de Berlin.', 7],
            ['Urbanisation du monde', 'Décrire la croissance des villes et les contrastes au sein d’une métropole.', 5],
            ['Mondialisation', 'Identifier les acteurs, les flux et les territoires de la mondialisation.', 6],
            ['Lecture de carte', 'Lire le titre, la légende, l’échelle et l’orientation pour analyser une carte.', 4, 'Compétence à réactiver à chaque chapitre.'],
            ['Croquis de géographie', 'Réaliser un croquis avec une légende organisée et des figurés adaptés.', 5],
        ],
    ];

    /**
     * Chaque matière reçoit les notions et sous-notions de son programme.
     */
    public function run(): void
    {
        Matiere::query()->select(['id_matiere', 'nom'])->each(function (Matiere $matiere): void {
            foreach (self::PROGRAMME[$matiere->nom] ?? [] as $notion) {
                $parente = $this->creer($matiere, $notion);

                foreach ($notion[4] ?? [] as $sousNotion) {
                    $this->creer($matiere, $sousNotion, $parente);
                }
            }
        });
    }

    /**
     * @param  array<int, mixed>  $donnees
     */
    private function creer(Matiere $matiere, array $donnees, ?Notion $parente = null): Notion
    {
        return Notion::create([
            'nom' => $donnees[0],
            'description' => $donnees[1],
            'coef_progression' => $donnees[2],
            'commentaire' => $donnees[3] ?? null,
            'id_matiere' => $matiere->id_matiere,
            'id_notion_parente' => $parente?->id_notion,
        ]);
    }
}
