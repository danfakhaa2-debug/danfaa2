<?php

/**
 * Vérifie qu'un champ n'est pas vide après nettoyage.
 * @param string $valeur
 * @return bool
 */
function champ_requis(string $valeur): bool
{
    return !empty(trim($valeur));
}

/**
 * Nettoie une valeur avant affichage HTML.
 * @param string $valeur
 * @return string
 */
function nettoyer(string $valeur): string
{
    return htmlspecialchars(trim($valeur));
}

?>