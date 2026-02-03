<?php
session_start();
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../media/iconeSito/logosito/logo.png">
    <title>Pagina Principale</title>
    <link rel="stylesheet" href="../css/home.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <img src="../media/iconeSito/logosito/logo.png" alt="Logo">
        </div>
        <div class="search-bar">
            <input type="text" placeholder="Cerca" id="ricerca">
        </div>
        <div class="aggiungiContenuto">
            <?php 
            if (isset($_SESSION['username'])) { //Se sei loggato puoi aggiungere contenuto
                echo '<a href="aggiungiContenuto.php"><img src="../media/iconeSito/aggiungiIco.png" alt="Aggiungi Contenuto" title="Aggiungi Contenuto" ></a>';
            } else { //se non sei loggato vieni indirizzato alla pagina di login
                echo '<img src="../media/iconeSito/aggiungiIco.png" alt="Accesso" onclick="location.href=\'accesso.php\'" >';
            }
            ?>
        </div>
        <button class="toggle-classifica" id="toggle-classifica-btn" style="display: none;">
            Mostra Classifica
        </button>

        <div class="auth-buttons">
            <?php 
            if (isset($_SESSION['username'])) {
                echo "<span>Benvenuto, <strong>$username</strong>!</span>"; //Messaggio di benvenuto
                echo '<a href="profilo.php" target="_blank"><img src="../media/iconeSito/profiloIco.png" alt="Profilo" title="Il Mio Profilo"></a>'; //Il mio Profilo button
                echo '<a href="../php/logout.php"><img src="../media/iconeSito/logoutIco.png" alt="Logout" title="Logout"></a>'; //Logout button
            } else {
                echo '<button id="login" onclick="location.href=\'accesso.php\'">Login</button>'; //login button
                echo '<button id="registrati" onclick="location.href=\'register.php\'">Registrati</button>'; //registrati button
            }
            ?>
        </div>
    </header>
    <!-- Container principale -->
    <div class="container">
        <!-- Sidebar sinistra -->
        <aside class="left">
        <ul> <!--categorie per filtrare-->
            <li><img src="../media/iconeSito/IconeCategorie/icons8-menu-100.png"><a href='home.php?'>Tutte le categorie</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-corgi-50.png"><a href='home.php?categoria=animali'>Animali</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-martello-64.png"><a href='home.php?categoria=bricolage'>Bricolage</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-cucina-50.png"><a href='home.php?categoria=cucina'>Cucina</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-joystick-50.png"><a href='home.php?categoria=giochi'>Giochi</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-laptop-e-telefono-64.png"><a href='home.php?categoria=informatica'>Informatica</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-media-64.png"><a href='home.php?categoria=media'>Media</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-calcio-2-50.png"><a href='home.php?categoria=sport'>Sport</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-matita-80-2.png"><a href='home.php?categoria=studio'>Studio</a></li>
            <li><img src="../media/iconeSito/IconeCategorie/icons8-aereo-50.png"><a href='home.php?categoria=viaggi'>Viaggi</a></li>
        </ul>
    </aside>
        <div id="overlay"></div>
        <!-- Contenuto principale -->
        <main>
            <?php
            require_once "../php/howto.php";
            // Connessione al database
            $connection_string = "host=$host port=$port dbname=$db user=$username password=$password";
            $dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database: ' . pg_last_error());
            // Query per recuperare tutorial
            //Se siamo loggati ne vediamo 50, altrimenti 3           
            if(isset($_SESSION['username'])){
                $n = 50;
            }else{
                $n = 3;
            }
            if (isset($_GET['categoria'])) { //query al database per categoria
                $categoria = $_GET['categoria'];
                $query = " SELECT c.titolo, c.descrizione, u.url, c.id_cont, c.id_utente, ut.username FROM contenuti c 
                LEFT JOIN urls u ON c.id_url = u.id_url 
                LEFT JOIN utenti ut ON c.id_utente = ut.id_utente 
                WHERE c.categoria = $1 ORDER BY c.created_at DESC LIMIT $n";
                $result = pg_query_params($dbconn, $query ,array($categoria)); 
            }else{ //query al database senza categoria
                $query= "SELECT c.titolo, c.descrizione, u.url, c.id_cont, c.id_utente, ut.username FROM contenuti c 
                LEFT JOIN urls u ON c.id_url = u.id_url 
                LEFT JOIN utenti ut ON c.id_utente = ut.id_utente 
                ORDER BY c.created_at DESC LIMIT $n";
                $result = pg_query($dbconn, $query);
            }
            if (!$result) { //Se la query non da' risultato
                echo "<p>Errore nel recupero dei contenuti: " . pg_last_error($dbconn) . "</p>";
                exit;
            }
            while ($row = pg_fetch_assoc($result)) { 
                echo "<div class='tutorial'>"; //Classe utilizzata per il css
                echo '<div class="titolo"> <h3>' . htmlspecialchars($row['titolo']) . '</h3></div>';
                echo "<div class='autore'>". "Autore: " . htmlspecialchars($row ['username']) . "</div>";
                echo "<p>" . htmlspecialchars($row['descrizione']) . "</p>";
                if (!empty($row['url'])) {
                    echo "<div id='contImg' class='image-container'>";
                    if (str_ends_with($row['url'], '.mp4') || str_ends_with($row['url'], '.avi') || str_ends_with($row['url'], '.mov')) {
                        echo "<video src='../media/" . htmlspecialchars($row['url']) . "' autoplay controls muted> Contenuto non visualizzabile </video>";
                    } else {
                        echo "<img id='image' src='" . htmlspecialchars($row['url']) . "' alt='Immagine' onclick='toggleZoom(this)'>";
                    }
                    echo "</div>";
                }

                // Commenti. Query al database
                $query_comments = " SELECT c.commento, u.username FROM commenti c JOIN utenti u ON c.id_utente = u.id_utente WHERE c.id_cont = $1 ORDER BY c.id_commento DESC";
                $result_comments = pg_query_params($dbconn, $query_comments, array($row['id_cont']));
                //Spazio per inserire un commento
                echo "<div id='comments-section" . htmlspecialchars($row['id_cont']) . "'class='comments-section'>";
                echo "<h3>Commenti</h3>";
                echo "<form id='salvaCommento-form' action='../php/salvaCommento.php' method='POST' >";
                echo "<input type='hidden' name='id_cont' value='" . htmlspecialchars($row['id_cont']) . "'>";
                echo "<textarea id='commento' name='commento' placeholder='Scrivi un commento...' required></textarea>";
                echo "<button id='submit-comment'>Invia</button>";
                
                echo "</form>";

                if ($result_comments) {
                    while ($comment = pg_fetch_assoc($result_comments)) {
                        echo "<div class='comment'>";
                        echo "<strong>" . htmlspecialchars($comment['username']) ." : </strong> <span>" . htmlspecialchars($comment['commento']) . "</span> <p></p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>Nessun commento trovato.</p>";
                }
                echo "</div>";

                // Likes
                if(isset($_SESSION['username'])){ 
                    //Solo se utente ha effettuato l'accesso può vedere numero di mi piace
                $likes_query = "SELECT * FROM likes WHERE id_cont = $1"; //Query al database
                $likes_result = pg_query_params($dbconn, $likes_query, array($row['id_cont']));
                $likes_count = pg_num_rows($likes_result);

                $utente = $_SESSION['username'];
                $query_user = "SELECT id_utente FROM utenti WHERE username = $1";
                
                $result_user = pg_query_params($dbconn, $query_user, array($utente));
                $row_user = pg_fetch_assoc($result_user);
                $id_utente = $row_user['id_utente'];
                // Controlla se il like è già presente
                $id_cont = $row['id_cont']; // Assegna l'ID del contenuto
                $check_like = "SELECT 1 FROM likes WHERE id_cont = $1 AND id_utente = $2";
                $check_result_like = pg_query_params($dbconn, $check_like, array($id_cont, $id_utente));

                echo "<div class='like-section'>";
                if (pg_num_rows($check_result_like) == 0) { // Se non c'è un like, immagine cliccabile
                    echo "<img id='likeImage-" . $row['id_cont'] . "' src='../media/iconeSito/likeNonMesso.png' alt='Like' class='like-icon' onclick='addLike(" . $row['id_cont'] . ")' title='Metti Mi Piace'>";
                } else { // Se c'è già un like, immagine non cliccabile
                    echo "<img id='likeImage-" . $row['id_cont'] . "' src='../media/iconeSito/likeIco.png' alt='Like' class='like-icon' title='Mi Piace' style='pointer-events: none; opacity: 0.6;'>";
                }
                echo "<span id='like-count-" . $row['id_cont'] . "'>$likes_count</span> &nbspMi Piace";
                echo "</div>";
            } else {
                //Se utente non ha effettuato l'accesso non vedrà il numero di like, premento il pulsante per mettere like verrà reindirizzato alla pagina di accesso
                echo "<a href='accesso.php'><img id='likeImage' src='../media/iconeSito/likeIco.png' alt='Like' class='like-icon' title='Metti Mi Piace'></a>";
            }
                echo "</div>"; // Chiusura tutorial
            }
            pg_close($dbconn);

            if (!isset($_SESSION['username'])) {  
                echo '<div class="auth-buttons" style="display: flex; justify-content: center; gap: 5px; margin-top: 10px;">';    
                echo '<p>Per vedere altro : </p>';
                echo '<button id="login" onclick="location.href=\'accesso.php\'">Login</button>'; 
                echo '<button id="registrati" onclick="location.href=\'register.php\'">Registrati</button>'; 
                echo '</div>';
                echo '</div>';
            }
            ?>  
          </main>

        <!-- Sidebar destra -->
        <aside class="right">
    <br>
    <img src="../media/iconeSito/classificaIco.png" width="80px" height="80px" >
    <h2>CLASSIFICA LIKES</h2>
    <ul>
        <?php include '../php/Classifica.php'; ?>
    </ul>
</aside>
    </div>
    <!-- Footer -->
    <footer>
        <div class="logo">
            <img src="../media/iconeSito/logoSito/logo.png" alt="Logo">
        </div>
        <div class="footer-contattaci">
            <h3>Contattaci</h3>
            <ul>
                <li>
                    Sede: <a href="https://www.google.com/maps?q=Via+Giovanni+Paolo+II,+132,+84084+Fisciano+SA,+Italia" target="_blank">Via Giovanni Paolo II, 132, 84084 Fisciano SA</a>
                </li>
                <li>
                    Telefono: <a href="tel:+393313235323">+39 3313235323</a>
                </li>
            </ul>
        </div>
        <div class="footer-privacy">
            <h3>Diritti e privacy</h3>
            <ul>
                <li><a href="https://www.termsfeed.com/live/7470a5fa-e3be-4160-909d-ab8d9b66aeae" target="_blank">Privacy Policy</a></li>
                <li><a href="https://www.termsfeed.com/live/0c91da80-816f-4ffd-99d5-c8f9149c1c91" target="_blank">Cookie Policy</a></li>
            </ul>
        </div>
        <div class="footer-chisiamo">
            <h3>Chi Siamo</h3>
            <p><a href="mailto:e.avallone22@studenti.unisa.it">e.avallone22@studenti.unisa.it </a><br> <a href="mailto:e.barbato7@studenti.unisa.it">e.barbato7@studenti.unisa.it</a> <br>
             <a href="mailto:f.debonis4@studenti.unisa.it">f.debonis4@studenti.unisa.it </a> <br> <a href="mailto:l.celentano14@studenti.unisa.it">l.celentano14@studenti.unisa.it </a></p>
        </div>
    </footer>

<script src="../js/scripthome.js"></script>

</body>
</html>