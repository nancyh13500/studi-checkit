<?php
/**
 * Modèle de configuration de la base de données.
 *
 * Sur le serveur : copiez ce fichier en "config.local.php" (même dossier)
 * et remplacez les valeurs. config.local.php n'est pas versionné dans git.
 *
 * Exemple Alwaysdata (compte "moncompte") :
 *   host => 'mysql-moncompte.alwaysdata.net'
 *   name => 'moncompte_checkit'
 *   user => 'moncompte'
 */
return [
    'host' => 'mysql-moncompte.alwaysdata.net',
    'name' => 'moncompte_checkit',
    'user' => 'moncompte',
    'pass' => 'mot-de-passe-a-remplacer',
    // 'debug' => true,  // affiche le détail des erreurs de connexion (ne pas laisser en production)
];
