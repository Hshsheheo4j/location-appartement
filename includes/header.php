<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Location Appartement</title>

<link rel="stylesheet"
href="/location-appartement/css/style.css">

</head>

<body>

<header>

<div class="logo">
Location Appartement
</div>

<nav>

<a href="index.php">Accueil</a>

<a href="appartements.php">
Appartements
</a>

<a href="contact.php">
Contact
</a>

<?php if(isset($_SESSION['user_id'])): ?>

<a href="profil.php">
Profil
</a>

<a href="logout.php">
Déconnexion
</a>

<?php else: ?>

<a href="login.php">
Connexion
</a>

<?php endif; ?>

</nav>

</header>