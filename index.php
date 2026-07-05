<?php
require_once 'includes/config.php';
include 'includes/header.php';

$req = $pdo->query("
SELECT * FROM appartements
ORDER BY id DESC
LIMIT 6
");
?>

<section class="hero">

<div class="hero-content">

<h1>
Trouvez votre appartement idéal
</h1>

<p>
Location rapide partout au Maroc
</p>

<form
action="appartements.php"
method="GET"
class="search-box">

<input
type="text"
name="ville"
placeholder="Ville">

<input
type="number"
name="prix"
placeholder="Budget">

<button type="submit">
Rechercher
</button>

</form>

</div>

</section>

<section class="section">

<h2 class="section-title">
Appartements Récents
</h2>

<div class="cards">

<?php while($app=$req->fetch()): ?>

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