<?php
    require 'header.php';
    require 'bdd.php';

    $bdd = connexion();
    $oeuvres = $bdd->query('SELECT * FROM oeuvres');
?>
<div id="liste-oeuvres">
    <?php foreach($oeuvres as $oeuvre): ?>
        <article class="oeuvre">
            <!-- Insertion de la fonction htmlspecialchars pour renforcer la sécurité et éviter les faille XSS  -->
            <a href="oeuvre.php?id=<?= htmlspecialchars($oeuvre['id']) ?>">
                <img src="<?= htmlspecialchars($oeuvre['image']) ?>" alt="<?= htmlspecialchars($oeuvre['titre']) ?>">
                <h2><?= htmlspecialchars($oeuvre['titre']) ?></h2>
                <p class="description"><?= htmlspecialchars($oeuvre['artiste']) ?></p>
            </a>
        </article>
    <?php endforeach; ?>
</div>
<?php require 'footer.php'; ?>