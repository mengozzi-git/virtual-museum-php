<?php
// Esempio di file di configurazione
// Rinomina questo file in 'db_config.php' e inserisci le tue credenziali

$host = "localhost";
$user = "root";       // Inserisci qui il tuo username DB
$password = "";       // Inserisci qui la tua password DB
$database = "requisiti_esame"; // Nome del tuo database

$connessione = new mysqli($host, $user, $password, $database);

if ($connessione === false) {
    die("errore di connessione: " . mysqli_connect_error());
}
?>