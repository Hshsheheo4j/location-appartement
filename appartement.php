<?php

require_once 'includes/config.php';
include 'includes/header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare(
"SELECT * FROM appartements WHERE id=?"
);

$stmt->execute([$id]);

$app = $stmt->fetch();

if(!$app)
{
die("Appartement introuvable");
}
?>

<section class="section">

<div
style="
display:grid;
grid-template-columns:1fr 1fr;
gap:40px;
">

<div>

<img
src="uploads/<?= $app['image'] ?>"
style="
width:100%;
border-radius:15px;
">

</div>

<div>

<h1>
<?= $app['titre'] ?>
</h1>

<br>

<p class="price">
<?= $app['prix'] ?> DH / Nuit
</p>

<br>

<p>

<strong>Ville :</strong>

<?= $app['ville'] ?>

</p>

<br>

<p>

<strong>Adresse :</strong>

<?= $app['adresse'] ?>

</p>

<br>

<p>

<strong>Surface :</strong>

<?= $app['superficie'] ?> m²

</p>

<br>

<p>

<strong>Chambres :</strong>

<?= $app['chambres'] ?>

</p>

<br>

<p>

<strong>Salles de bain :</strong>

<?= $app['salles_bain'] ?>

</p>

<br>

<p>

<?= $app['description'] ?>

</p>

<br>

<a
class="btn"
href="reservation.php?id=<?= $app['id'] ?>">

Réserver

</a>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>