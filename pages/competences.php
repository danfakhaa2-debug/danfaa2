<?php

$competences = [

    [
        "titre" => "HTML / CSS",
        "description" => "Création de sites web modernes et responsives."
    ],

    [
        "titre" => "Java",
        "description" => "Développement d’applications et programmation orientée objet."
    ],

    [
        "titre" => "PHP",
        "description" => "Création de sites dynamiques et gestion côté serveur."
    ],

    [
        "titre" => "Python",
        "description" => "Programmation et résolution de problèmes algorithmiques."
    ],

    [
        "titre" => "C / Algorithmique",
        "description" => "Maîtrise des bases de programmation et logique algorithmique."
    ],

    [
        "titre" => "Base de données",
        "description" => "Conception et gestion de bases de données."
    ],

    [
        "titre" => "Cisco / Réseau",
        "description" => "Configuration de réseaux et notions d’administration réseau."
    ]

];

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Compétences</title>

    <link rel="stylesheet" href="../css/style.css">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

</head>

<body>

<?php require '../composants/navigation.php'; ?>

<section class="skills">

    <?php foreach ($competences as $competence): ?>

        <div class="skill">

            <h3><?= htmlspecialchars($competence['titre']) ?></h3>

            <p><?= htmlspecialchars($competence['description']) ?></p>

        </div>

    <?php endforeach; ?>

</section>

<?php require '../composants/pied-de-page.php'; ?>

</body>
</html>