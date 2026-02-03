<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Verifica se il form è stato inviato
if (isset($_POST['login'])) {
    // Riceve i dati dal form
    $username1 = trim($_POST['usernameLog']);
    $pass = $_POST['passwordLog'];

    // Connessione al database
    require "howto.php";
    $db = pg_connect($connection_string)
        or die("Impossibile connettersi al database: " . pg_last_error());

    // Prepara la query per cercare l'utente nel database
    $sql = "SELECT * FROM utenti WHERE username = $1";
    pg_prepare($db, "queryselezione", $sql);
    $result = pg_execute($db, "queryselezione", array($username1));

    // Verifica se l'utente esiste nel database
    if ($row = pg_fetch_assoc($result)) {
        $ver=(password_verify($pass,$row['password']));
        // Confronta la password hashata
        if (password_verify($pass, $row['password'])) {
            // Password corretta: salva l'username nella sessione e reindirizza alla pagina riservata
            $_SESSION['username'] = $username1;
            $_SESSION['autenticato'] = true;
            header("Location: ../html/home.php");
            exit();
        } else {
            // Password errata
            echo "<script> alert('Password Errata'); window.history.back();</script>";
        }
    } else {
        // Username non trovato
        echo "<script> alert('Username non trovato. Riprova'); window.history.back();</script>";
    }

    // Chiude la connessione al database
    pg_close($db);
} else {
    echo "Accesso non autorizzato.";
}
?>