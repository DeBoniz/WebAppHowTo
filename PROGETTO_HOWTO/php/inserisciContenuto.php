<?php
session_start();

$utente = $_SESSION['username'];

require_once "howto.php";

//Creazione connessione
$connection_string = "host=$host port=$port dbname=$db user=$username password=$password";
$dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database: ' . pg_last_error());

// Controllo invio del modulo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prelevo i dati dal modulo
    $titolo = trim($_POST['titolo']);
    $categoria = trim($_POST['categoria']);
    $descrizione = trim($_POST['descrizione']);
    
    // Verifico che tutti i campi siano non vuoti
    if (empty($titolo) || empty($categoria) || empty($descrizione) || empty($_FILES['fileElem']['name'])) {    
        echo "<script> alert('Tutti i campi sono obbligatori'); 
            window.history.back();
            </script>";
        exit;
        
    }

    $uploads_dir = "../media/"; // Directory dove salvare i file
    // Cicla su tutti i file caricati
    foreach ($_FILES as $key => $file) {
        
        $tmp_name = $file['tmp_name'];
        $name = basename($file['name']);
        // Nuovo percorso in cui verrà salvato il file
        $path =  $uploads_dir . $name;
        $car = move_uploaded_file($tmp_name,$path);

        if ($car) {
            $file_url=$path;
        } else {
            echo "<script> alert('Errore nel caricamento del file'); 
            window.history.back();
            </script>";
        }
            
    }

}
    // Ottieni l'id_utente dal nome utente
    $query_user = "SELECT id_utente FROM utenti WHERE username = $1";
    $result_user = pg_prepare($dbconn, "get_user", $query_user);
    $result_user = pg_execute($dbconn, "get_user", array($utente));

    $id_utente = pg_fetch_result($result_user, 0, 'id_utente');

    // Inserimento nella tabella 'urls' solo se il file è stato caricato
    if ($file_url) {
        $sql_url = "INSERT INTO urls (url) VALUES ($1) RETURNING id_url";
        $result_url = pg_prepare($dbconn, "insert_url", $sql_url);
        $result_url = pg_execute($dbconn, "insert_url", array($file_url));
        $id_url = pg_fetch_result($result_url, 0, 'id_url');
    }

    // Inserimento nella tabella 'contenuti'. ID_UTENTE, TITOLO, CATEGORIA, DESCRIZIONE
    $sql_contenuti = "INSERT INTO contenuti (id_utente, titolo, categoria, descrizione, id_url) VALUES ($1, $2, $3, $4,$5) RETURNING id_cont";
    $result_contenuti = pg_prepare($dbconn, "insert_contenuti", $sql_contenuti);
    $result_contenuti = pg_execute($dbconn, "insert_contenuti", array($id_utente, $titolo, $categoria, $descrizione, $id_url));

    if ($result_contenuti) {

        $id_cont = pg_fetch_result($result_contenuti, 0, 'id_cont');
        
    } else {
        echo "<script> alert('Errore nell inserimento del contenuto'); 
            window.history.back();
            </script>";
    }
    
    // Chiudo la connessione al database
    pg_close($dbconn);
header("Location: ../html/home.php");
exit;
?>

