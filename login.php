<?php

session_start();
require_once 'includes/config.php';

$error = "";

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $req = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $req->execute([$email]);

    $user = $req->fetch();

    if($user && password_verify($password,$user['password']))
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin')
        {
            header("Location: admin/dashboard.php");
        }
        elseif($user['role'] == 'fournisseur')
        {
            header("Location: fournisseur/dashboard.php");
        }
        else
        {
            header("Location: client/dashboard.php");
        }

        exit();
    }
    else
    {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Connexion</title>

<link rel="stylesheet"
href="css/login.css">

</head>

<body>

<div class="login-container">

<form method="POST" id="loginForm">

<h2>Connexion</h2>

<?php if($error): ?>
<div class="error">
<?= $error ?>
</div>
<?php endif; ?>

<input
type="email"
name="email"
id="email"
placeholder="Email"
required>

<input
type="password"
name="password"
id="password"
placeholder="Mot de passe"
required>

<button
name="login"
type="submit">
Connexion
</button>

<p>

Pas encore inscrit ?

<a href="register.php">

Créer un compte

</a>

</p>

</form>

</div>

<script src="js/auth.js"></script>

</body>
</html>