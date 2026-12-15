<?php

function liste_categories(): array
{
    $statement = Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id');

    return $statement->fetchAll();
}