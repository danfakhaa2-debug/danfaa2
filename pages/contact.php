<?php
require '../fonctions.php';

$erreurs_contact = [];
$succes_contact = false;

$nom = '';
$email = '';
$message = '';

$erreurs_projet = [];
$succes_projet = false;

$nom_projet = '';
$email_projet = '';
$type_projet = '';
$description = '';
$budget = '';

/* FORMULAIRE CONTACT */

if (isset($_POST['envoyer_contact'])) {

    $nom = nettoyer($_POST['nom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    $message = nettoyer($_POST['message'] ?? '');

    if (!champ_requis($nom)) {
        $erreurs_contact[] = "Le nom est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs_contact[] = "Adresse email invalide.";
    }

    if (!champ_requis($message)) {
        $erreurs_contact[] = "Le message est obligatoire.";
    }

    if (empty($erreurs_contact)) {
        $succes_contact = true;
    }
}

/* DEMANDE PROJET */

if (isset($_POST['envoyer_projet'])) {

    $nom_projet = nettoyer($_POST['nom_projet'] ?? '');
    $email_projet = nettoyer($_POST['email_projet'] ?? '');
    $type_projet = nettoyer($_POST['type_projet'] ?? '');
    $description = nettoyer($_POST['description'] ?? '');
    $budget = nettoyer($_POST['budget'] ?? '');

    if (!champ_requis($nom_projet)) {
        $erreurs_projet[] = "Le nom est obligatoire.";
    }

    if (!filter_var($email_projet, FILTER_VALIDATE_EMAIL)) {
        $erreurs_projet[] = "Adresse email invalide.";
    }

    if (!champ_requis($type_projet)) {
        $erreurs_projet[] = "Le type de projet est obligatoire.";
    }

    if (!champ_requis($description)) {
        $erreurs_projet[] = "La description est obligatoire.";
    }

    if (!champ_requis($budget)) {
        $erreurs_projet[] = "Le budget est obligatoire.";
    }

    if (empty($erreurs_projet)) {
        $succes_projet = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Contact</title>

    <link rel="stylesheet" href="../css/style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<?php require '../composants/navigation.php'; ?>

<section>

    <h2>Contact</h2>

    <!-- RECHERCHE -->

    <form class="search-bar" action="projets.php" method="GET">

        <p class="search-title">Rechercher un projet</p>

        <input type="text" name="q" placeholder="Tape ici...">

        <button type="submit">Rechercher</button>

    </form>

    <!-- FORMULAIRE CONTACT -->

    <form method="POST">

        <input type="text"
               name="nom"
               placeholder="Nom"
               value="<?= htmlspecialchars($nom) ?>">

        <input type="email"
               name="email"
               placeholder="Email"
               value="<?= htmlspecialchars($email) ?>">

        <textarea name="message"
                  placeholder="Message"><?= htmlspecialchars($message) ?></textarea>

        <button type="submit" name="envoyer_contact">
            Envoyer
        </button>

    </form>

    <?php if (!empty($erreurs_contact)) : ?>

        <div class="card">

            <?php foreach ($erreurs_contact as $erreur) : ?>

                <p><?= $erreur ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <?php if ($succes_contact) : ?>

        <div class="card">

            <p>Message envoyé avec succès ✅</p>

        </div>

    <?php endif; ?>

    <!-- DEMANDE PROJET -->

    <h2>Demande de projet</h2>

    <form method="POST">

        <input type="text"
               name="nom_projet"
               placeholder="Nom"
               value="<?= htmlspecialchars($nom_projet) ?>">

        <input type="email"
               name="email_projet"
               placeholder="Email"
               value="<?= htmlspecialchars($email_projet) ?>">

        <input type="text"
               name="type_projet"
               placeholder="Type de projet"
               value="<?= htmlspecialchars($type_projet) ?>">

        <textarea name="description"
                  placeholder="Description"><?= htmlspecialchars($description) ?></textarea>

        <input type="text"
               name="budget"
               placeholder="Budget"
               value="<?= htmlspecialchars($budget) ?>">

        <button type="submit" name="envoyer_projet">
            Envoyer
        </button>

    </form>

    <?php if (!empty($erreurs_projet)) : ?>

        <div class="card">

            <?php foreach ($erreurs_projet as $erreur) : ?>

                <p><?= $erreur ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <?php if ($succes_projet) : ?>

        <div class="card">

            <h3>Récapitulatif de votre demande</h3>

            <p><strong>Nom :</strong> <?= $nom_projet ?></p>

            <p><strong>Email :</strong> <?= $email_projet ?></p>

            <p><strong>Type de projet :</strong> <?= $type_projet ?></p>

            <p><strong>Description :</strong> <?= $description ?></p>

            <p><strong>Budget :</strong> <?= $budget ?></p>

        </div>

    <?php endif; ?>

</section>

<?php require '../composants/pied-de-page.php'; ?>

</body>
</html>