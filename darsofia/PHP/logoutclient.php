<?php
session_start();

session_unset();    // ❌ Supprime toutes les variables de session
session_destroy();  // ❌ Détruit la session côté serveur

header("Location: login-signup.php");
exit;?>