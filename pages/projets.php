<?php

require '../fonctions.php';

$projets = [

    [
        "titre" => "Système d’ouverture de porte automatisé (Arduino)",

        "description" => "Ce projet consiste en la conception et la réalisation d’un système intelligent permettant l’ouverture automatique d’une porte à l’aide d’une carte Arduino et de capteurs électroniques.",

        "details" => "L’objectif était de simuler une solution domotique moderne en intégrant des composants matériels et une logique de programmation en langage C.",

        "experience" => "Ce projet m’a permis de développer mes compétences en systèmes embarqués, en électronique et en résolution de problèmes concrets.",

        "technologies" => ["Arduino", "C", "Capteurs électroniques"],

        "image" => "../images/imageeeeeee.jpeg"
    ],

    [
        "titre" => "Programme de saisie et traitement de données",

        "description" => "Ce projet consiste en la création d’un programme permettant de saisir, stocker et traiter des données à partir du clavier.",

        "details" => "L’objectif principal était de mettre en pratique les bases de l’algorithmique notamment les structures conditionnelles, les boucles et la gestion des entrées/sorties.",

        "experience" => "Ce travail m’a permis de développer une logique de programmation rigoureuse et de renforcer ma capacité à résoudre des problèmes de manière structurée.",

        "technologies" => ["Algorithmique", "Langage C"],

        "image" => "../images/repertoire.png"
    ],

    [
        "titre" => "Création d’un portfolio web personnel",

        "description" => "Ce projet consiste en la conception et le développement d’un site web personnel visant à présenter mon profil, mes compétences et mes réalisations.",

        "details" => "L’objectif était de créer une interface moderne, responsive et agréable à naviguer en utilisant les technologies du web.",

        "experience" => "Ce projet m’a permis de maîtriser les bases du HTML et du CSS ainsi que l’organisation et la structuration d’un projet web complet.",

        "technologies" => ["HTML", "CSS", "PHP"],
        "image" => ""
        
    ]

];

$mot_cle = nettoyer($_GET['q'] ?? '');

$resultats = [];

if ($mot_cle !== '') {

    foreach ($projets as $projet) {

        if (
            stripos($projet['titre'], $mot_cle) !== false ||

            stripos($projet['description'], $mot_cle) !== false
        ) {

            $resultats[] = $projet;
        }
    }

} else {

    $resultats = $projets;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Mes Projets</title>

    <link rel="stylesheet" href="../css/style.css">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

</head>

<body>

<?php require '../composants/navigation.php'; ?>

<section>

    <h2>Mes réalisations</h2>

    <form method="GET">

        <input type="text"
               name="q"
               placeholder="Rechercher un projet..."
               value="<?= htmlspecialchars($mot_cle) ?>">

    </form>
<?php foreach ($resultats as $projet) : ?>

    <div class="card">

        <?php if (!empty($projet['image'])) : ?>

            <img src="<?= htmlspecialchars($projet['image']) ?>"
                 alt="<?= htmlspecialchars($projet['titre']) ?>">

        <?php endif; ?>

        <div class="content">

            <h3><?= htmlspecialchars($projet['titre']) ?></h3>

            <p>
                <?= htmlspecialchars($projet['description']) ?>
            </p>

            <p>
                <?= htmlspecialchars($projet['details']) ?>
            </p>

            <p>
                <?= htmlspecialchars($projet['experience']) ?>
            </p>

            <p>
                <strong>Technologies :</strong>

                <?php foreach ($projet['technologies'] as $tech) : ?>
                    <?= htmlspecialchars($tech) ?>
                <?php endforeach; ?>
            </p>

        </div>

    </div>

<?php endforeach; ?>
    

                   
 <?php if (empty($resultats)): ?>

        <div class="card">

            Aucun projet ne correspond à votre recherche.

        </div>

    <?php endif; ?>

</section>

<?php require '../composants/pied-de-page.php'; ?>

</body>
</html>