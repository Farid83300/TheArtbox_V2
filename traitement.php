<?php

require 'bdd.php';
$bdd = connexion();

// Condition pour vérifier que tous les champs sont remplis, que la description a au moins 3 caractères et que l'URL de l'image est valide
if(empty($_POST['titre']) || empty($_POST['description']) || empty($_POST['artiste']) || empty($_POST['image'])
    || strlen($_POST['description']) < 3
    || !filter_var($_POST['image'], FILTER_VALIDATE_URL)
    ) {
    header('Location: ajouter.php');
    exit;
} else {
    // Insertion de la fonction htmlspecialchars pour renforcer la sécurité et éviter les faille XSS
    $titre = htmlspecialchars($_POST['titre']);
    $description = htmlspecialchars($_POST['description']);
    $artiste = htmlspecialchars($_POST['artiste']);
    $image = htmlspecialchars($_POST['image']);

    // Préparation de la requete d'insertion
    $requete = $bdd->prepare('INSERT INTO oeuvres (titre, description, artiste, image) VALUES (?, ?, ?, ?)');
    $requete->execute([$titre, $description, $artiste, $image]);

    //Methode qui nous renvoi sur la page de la dernière oeuvre inserer via la methode PDO lastInsertId
    header('location: oeuvre.php?id=' . $bdd->lastInsertId());
    exit;
}