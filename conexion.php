<?php
$host = 'localhost';
$dbname = 'restaurant';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8",$user, $pass);

    echo "connexion reussie";

}catch (PDOException $e){
    echo "Erreur connexion : ". $e->getMessage();
}
?>