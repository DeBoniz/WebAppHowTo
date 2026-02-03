<?php
session_start();
require_once "../php/howto.php";
$connection_string = "host=$host port=$port dbname=$db user=$username password=$password";
$dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_cont'])) {
    $idCont = intval($_POST['id_cont']);
    $utente = $_SESSION['username'];

    // Ottieni l'ID dell'utente dalla tabella "utenti"
    $query_user = "SELECT id_utente FROM utenti WHERE username = $1";
    $result_user = pg_query_params($dbconn, $query_user, array($utente));

    if (!$result_user || pg_num_rows($result_user) === 0) {
        //Utente non trovato nella tabella
        exit;
    }

    $row_user = pg_fetch_assoc($result_user);
    $id_utente = $row_user['id_utente'];

    // Controlla se il like è già presente
    $check_like = "SELECT 1 FROM likes WHERE id_cont = $1 AND id_utente = $2";
    $check_result_like = pg_query_params($dbconn, $check_like, array($idCont, $id_utente));

    if (pg_num_rows($check_result_like)>0) {
        exit;
    }

        // Aggiungi il like
        $insert_query_like = "INSERT INTO likes (id_cont, id_utente) VALUES ($1, $2)";
        $check_insert_like = pg_query_params($dbconn, $insert_query_like, array($idCont, $id_utente));
        if (!$check_insert_like) {
            exit;
        }

        // Controlla se il contenuto esiste già nella tabella classifica
        $check_query = "SELECT 1 FROM classifica WHERE id_cont = $1";
        $check_result = pg_query_params($dbconn, $check_query, array($idCont));

        if ($check_result && pg_num_rows($check_result) > 0) {
            // Aggiorna il numero di like
            $update_query = "UPDATE classifica SET likes = likes + 1 WHERE id_cont = $1";
            pg_query_params($dbconn, $update_query, array($idCont));
        } else {
            // Inserisci il contenuto con 1 like
            $insert_query = "INSERT INTO classifica (id_cont, likes) VALUES ($1, 1)";
            pg_query_params($dbconn, $insert_query, array($idCont));
    }
    pg_close($dbconn);
    echo "success";
    exit;
}
echo "error";
exit;
?>
