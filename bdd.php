<?php

function connexion() {
    
    try {

        return new PDO('mysql:dbname=artbox;host=localhost', 'root', 'root');

    } catch (\Exception $th) {

        echo 'Erreur de connexion à la base de données : ' . $th->getMessage();
        die;
        
    }
}