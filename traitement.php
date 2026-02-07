<?php

// Condition pour vérifier que tous les champs sont remplis, que la description a au moins 3 caractères et que l'URL de l'image est valide
if(empty($_POST['titre']) || empty($_POST['description']) || empty($_POST['artiste']) || empty($_POST['image'])
    || strlen($_POST['description']) < 3
    || !filter_var($_POST['image'], FILTER_VALIDATE_URL)
    ) {
    header('Location: ajouter.php');
    exit;
} else {

}