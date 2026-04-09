<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$nome_tabella = $_POST["nome_tabella"];
$nomi = $_POST["colonna_nome"];
$tipi = $_POST["colonna_tipo"];

$query = "CREATE TABLE $nome_tabella (";

for ($i = 0; $i < count($nomi); $i++) {

    $query .= $nomi[$i] . " " . $tipi[$i];

    if ($i < count($nomi) - 1) {
        $query .= ", ";
    }
}

$query .= ")";
echo $query;
if ($conn->query($query) === TRUE) {
    echo "Tabella creata con successo";
} else {
    echo "Errore: " . $conn->error;
}

$conn->close();

?>