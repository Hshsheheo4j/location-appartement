<?php

require_once 'includes/config.php';

$message = "";

if(isset($_POST['register']))
{
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $photo = "default.png";

    if(!empty($_FILES['photo']['name']))
    {
        $photo =
        time().'_'.
        $_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            'uploads/'.$photo
        );
    }

    $check = $pdo->prepare(
        "SELECT id FROM users WHERE email=?"
    );

    $check->execute([$email]);

    if($check->rowCount() > 0)
    {
        $message = "Email déjà utilisé.";
    }
    else
    {
        $insert = $pdo->prepare(
        "INSERT INTO users
        (
        nom,
        prenom,
        email,
        telephone,
        password,
        photo,
        role
        )
        VALUES
        (
        ?,?,?,?,?,?,?
        )");

        $insert->execute([
            $nom,
            $prenom,
            $email,
            $telephone,
            $password,
            $photo,
            $role
        ]);

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Inscription</title>

<link rel="stylesheet"
href="css/login.css">

</head>

<body>

<div class="login-container">

<form
method="POST"
enctype="multipart/form-data">

<h2>Inscription</h2>

<div class="error">
<?= $message ?>
</div>

<input
type="text"
name="nom"
placeholder="Nom"
required>

<input
type="text"
name="prenom"
placeholder="Prénom"
required>

<input
type="text"
name="telephone"
placeholder="Téléphone"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Mot de passe"
required>

<select
name="role">

<option value="client">
Client
</option>

<option value="fournisseur">
Fournisseur
</option>

</select>

<input
type="file"
name="photo">

<button
type="submit"
name="register">

Créer un compte

</button>

<p>

Déjà inscrit ?

<a href="login.php">

Connexion

</a>

</p>

</form>

</div>

<script src="js/auth.js"></script>

</body>
</html>