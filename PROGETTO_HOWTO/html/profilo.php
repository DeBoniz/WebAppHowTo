<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../media/favicon.ico">
    <title>Il Mio Profilo</title>
    <link rel="stylesheet" href="../css/profilo.css"> <!-- Collegamento al file CSS per lo stile della pagina -->
</head>
<body>

<?php
session_start(); // Avvia una sessione per l'utente
require_once "../php/howto.php"; // Include il file che contiene la stringa di connessione al database

// Verifica se l'utente è autenticato, altrimenti lo reindirizza alla pagina di accesso
if (!isset($_SESSION['username'])) {
    header("Location: accesso.php"); // Reindirizzamento alla pagina di login
    exit; // Interrompe l'esecuzione dello script
}

// Recupera il nome utente dalla sessione
$username = $_SESSION['username'];

// Connessione al database
$dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database: ' . pg_last_error());

// Query per ottenere le informazioni personali dell'utente autenticato
$query_user = "SELECT id_utente, username, email, created_at FROM utenti WHERE username = $1";
$result_user = pg_query_params($dbconn, $query_user, array($username)); // Esegui la query in modo sicuro usando parametri

// Controlla se la query ha restituito risultati validi
if (!$result_user || pg_num_rows($result_user) === 0) {
    echo "Errore nel recupero delle informazioni personali."; // Mostra un messaggio di errore
    exit; // Interrompe l'esecuzione dello script
}

// Estrae i dati dell'utente dalla query
$user_data = pg_fetch_assoc($result_user);

// Query per recuperare i post pubblicati dall'utente
$query_posts = " SELECT c.id_utente, c.titolo, c.descrizione, c.id_url, c.created_at, c.updated_at, c.categoria, u.url AS file_url
    FROM contenuti c
    LEFT JOIN urls u ON c.id_url = u.id_url
    WHERE id_utente = $1
    ORDER BY c.created_at DESC";
$result_posts = pg_query_params($dbconn, $query_posts, array($user_data['id_utente'])); // Esegui la query per ottenere i post dell'utente
?>

<header>
    <h1>Il Mio Profilo</h1> 
</header>
<main>
    <!-- Sezione con le informazioni personali dell'utente -->
    <section class="info-profilo">
        <h2>Informazioni Personali</h2>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p> <!-- Mostra l'username -->
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p> <!-- Mostra l'email -->
        <p><strong>Iscritto dal:</strong> <?php $date = new DateTime($user_data['created_at']); 
        echo $date->format('d/m/Y'); ?> <!-- Mostra la data di iscrizione formattata -->
        </p>
    </section>
    
    <!-- Sezione con i post pubblicati dall'utente -->
    <section class="post-pubblicati">
        <h2>I Miei Post</h2>
        <?php
        // Controlla se l'utente ha pubblicato almeno un post
        if ($result_posts && pg_num_rows($result_posts) > 0) {
            while ($post = pg_fetch_assoc($result_posts)) { // Itera sui post dell'utente
                echo "<div class='post'>"; // Contenitore del post
                echo "<h3>" . htmlspecialchars($post['titolo']) . "</h3>"; // Titolo del post
                echo "<p>" . htmlspecialchars($post['descrizione']) . "</p>"; // Descrizione del post
                if (!empty($post['file_url'])) { // Controlla se è presente un file associato al post
                    $file_url = htmlspecialchars($post['file_url']);
                    // Mostra un video se il file è un video
                    if (str_ends_with($file_url, '.mp4') || str_ends_with($file_url, '.avi')) {
                        echo "<video src='../media/" . htmlspecialchars($file_url) . "' controls></video>";
                    } else { // Altrimenti mostra un'immagine
                        echo "<img src='" . htmlspecialchars($file_url) . "' alt='Immagine'>";
                    }
                }
                $date = new DateTime($user_data['created_at']); // Estrae la data di creazione del post
                echo "<small>Pubblicato il: " . $date->format('d/m/Y') . "</small>"; // Mostra la data di pubblicazione
                echo "</div>"; // Fine del contenitore del post
            }
        } else {
            echo "<p>Non hai pubblicato nessun post.</p>"; // Messaggio se non ci sono post pubblicati
        }
        ?>
    </section>
</main>
    <!-- Footer -->
    <footer>
        <div class="logo">
            <img src="../media/iconeSito/logosito/logo.png" alt="Logo"> <!-- Mostra il logo nel footer -->
        </div>
        <div class="footer-contattaci">
            <h3>Contattaci</h3>
            <ul>
                <li>
                    Sede: <a href="https://www.google.com/maps?q=Via+Giovanni+Paolo+II,+132,+84084+Fisciano+SA,+Italia" target="_blank">Via Giovanni Paolo II, 132, 84084 Fisciano SA</a>
                </li>
                <li>
                    Telefono: <a href="tel:+393313235322">+39 3313235322</a>
                </li>
            </ul>
        </div>
        <div class="footer-privacy">
            <h3>Diritti e privacy</h3>
            <ul>
                <li><a href="/privacy-policy.html" target="_blank">Privacy Policy</a></li>
                <li><a href="/cookie-policy.html" target="_blank">Cookie Policy</a></li>
            </ul>
        </div>
        <div class="footer-chisiamo">
            <h3>Chi Siamo</h3>
            <p><a href="mailto:e.avallone22@studenti.unisa.it">e.avallone22@studenti.unisa.it </a><br> <a href="mailto:e.barbato7@studenti.unisa.it">e.barbato7@studenti.unisa.it</a> <br>
             <a href="mailto:f.debonis4@studenti.unisa.it">f.debonis4@studenti.unisa.it </a> <br> <a href="mailto:l.celentano14@studenti.unisa.it">l.celentano14@studenti.unisa.it </a></p>
        </div>
    
        <script>
        // Mostra o nasconde il footer in base alla posizione del mouse
        const footer = document.querySelector("footer");
        window.addEventListener("mousemove", (event) => {
            const windowHeight = window.innerHeight; // Altezza della finestra
            const mouseY = event.clientY; // Posizione verticale del mouse
            if (mouseY >= windowHeight - 50) { // Se il mouse è vicino al bordo inferiore
                footer.classList.add("visible");
            } else {
                footer.classList.remove("visible");
            }
        });
    </script>

<?php
pg_close($dbconn); // Chiude la connessione al database
?>