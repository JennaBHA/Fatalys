<?php

try
{
    $db = new PDO('mysql:host=localhost;dbname=manif', 'root', '');
}
catch (PDOException $e)
{
    print "Erreur : " . $e->getMessage() . "<br/>";
}