<?php

require_once 'includes/config.php';
include 'includes/header.php';

$sql =
"SELECT * FROM appartements WHERE 1=1";

$params=[];

if(!empty($_GET['ville']))
{
$sql.=" AND ville LIKE ?";
$params[]="%".$_GET['ville']."%";
}

if(!empty($_GET['prix']))
{
$sql.=" AND prix <= ?";
$params[]=$_GET['prix'];
}

$sql.=" ORDER BY id DESC";

$stmt=$pdo->prepare($sql);
$stmt->execute($params);

?>

<section class="section">

<h2 class="section-title">

Tous les Appartements

</h2>

<div class="cards">

<?php while($app=$stmt->fetch()): ?>

<div class="card">

<img
src="uploads/<?= $app['image'] ?>"
alt="">

<div class="card-body">

<h3>
<?= $app['titre'] ?>
</h3>

<p>
<?= $app['ville'] ?>
</p>

<p class="price">
<?= $app['prix'] ?> DH
</p>

<a
href="appartement.php?id=<?= $app['id'] ?>"
class="btn">

Voir Détails

</a>

</div>

</div>

<?php endwhile; ?>

</div>

</section>

<?php include 'includes/footer.php'; ?>