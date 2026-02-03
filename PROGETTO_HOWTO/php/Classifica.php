<?php
require_once "../php/howto.php";

// Connessione al database
$connection_string = "host=$host port=$port dbname=$db user=$username password=$password";
$dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database: ' . pg_last_error());

// Query per i primi 5 utenti con più likes
$query_classifica = "  SELECT u.username, SUM(COALESCE(cl.likes, 0)) AS total_likes FROM contenuti c JOIN utenti u ON c.id_utente = u.id_utente LEFT JOIN 
        classifica cl ON c.id_cont = cl.id_cont GROUP BY u.username ORDER BY total_likes DESC
    LIMIT 5";

$result_classifica = pg_query($dbconn, $query_classifica);

// Verifica risultati e generazione lista
if ($result_classifica) {
    $posizione = 1;
    while ($row = pg_fetch_assoc($result_classifica)) {
        echo "<li>";
        echo "<strong>#{$posizione} " . htmlspecialchars($row['username']) . "</strong>";
        echo "<span>" . htmlspecialchars($row['total_likes']) . " Likes</span>";
        echo "</li>";
        $posizione++;
    }
} else {
    echo "<li>Errore nel recupero della classifica</li>";
}

// Chiusura connessione al database
pg_close($dbconn);
?>
