<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../html/accesso.php");
    exit; 
} else{
$utente = $_SESSION['username'];
}
require_once "howto.php";

header('Content-Type: application/json'); 

//Creazione connessione
$connection_string = "host=$host port=$port dbname=$db user=$username password=$password";
$dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database: ' . pg_last_error());

// Controllo invio del modulo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prelevo i dati dal modulo
    $commento = trim($_POST['commento']);

    //Ottengo id utente
    if (isset($_POST['id_cont'])) {
        $id_cont = $_POST['id_cont'];
    } else {
        echo "ID Contenuto non trovato.";
    }
// Ottieni l'id_utente dal nome utente
$query_user = "SELECT id_utente FROM utenti WHERE username = $1";
$result_user = pg_prepare($dbconn, "get_user", $query_user);
$result_user = pg_execute($dbconn, "get_user", array($utente));

if ($result_user && pg_num_rows($result_user) > 0) {
    $id_utente = pg_fetch_result($result_user, 0, 'id_utente');
} else {
    echo "Errore: utente non trovato.";
    exit;
}

// Inserimento nella tabella 'commenti'
$sql_commenti = "INSERT INTO commenti (commento,id_cont,id_utente) VALUES ($1,$2,$3)"; //DA AGGIUNGERE ID_CONTENUTO
$result_commenti = pg_prepare($dbconn, "insert_commenti", $sql_commenti);
$result_commenti = pg_execute($dbconn, "insert_commenti", array($commento,$id_cont,$id_utente));
if ($result_commenti) {
    echo json_encode([
        'success' => true,
        'commento' => htmlspecialchars($commento),
        'username' => htmlspecialchars($utente)
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Errore nell\'inserimento del commento.']);
}
} else {
echo json_encode(['success' => false, 'error' => 'Richiesta non valida.']);
}
pg_close($dbconn);
 
?>