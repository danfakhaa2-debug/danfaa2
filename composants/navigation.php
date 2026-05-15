<?php
$page_courante = basename($_SERVER['PHP_SELF']);
?>

<header>

    <h2>Awa Dev</h2>

    <nav>

        <a href="/portfolio/index.php"
           <?php if ($page_courante === 'index.php') echo 'class="actif"'; ?>>
            Accueil
        </a>

        <a href="/portfolio/pages/projets.php"
           <?php if ($page_courante === 'projets.php') echo 'class="actif"'; ?>>
            Projets
        </a>

        <a href="/portfolio/pages/competences.php"
           <?php if ($page_courante === 'competences.php') echo 'class="actif"'; ?>>
            Compétences
        </a>

        <a href="/portfolio/pages/contact.php"
           <?php if ($page_courante === 'contact.php') echo 'class="actif"'; ?>>
            Contact
        </a>

    </nav>

</header>