<?php
session_start();
?>
<?php
require_once "howto.php";
// Creo la connessione
$connection_string = "host=$host port=$port dbname=$db user=$username password=$password";

// Connetto database
$dbconn = pg_connect($connection_string) or die('Impossibile connettersi al database: ' . pg_last_error());

// Controllo invio del modulo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prelevo i dati dal modulo
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);

    // Verifico che tutti i campi siano valorizzati
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        echo "<script>alert('Tutti i campi sono obbligatori.'); window.history.back();</script>";
        exit;
    }

    // Controllo che ci sia una sola '@'
    if (substr_count($email, '@') != 1) {
        echo "<script>alert('Errore: L\'email deve contenere un solo \'@\''); window.history.back();</script>";
        exit;
    }

    // Divido la parte locale e il dominio
    $parts = explode('@', $email);
    $nome = $parts[0]; // Parte prima della '@'
    $domain = $parts[1]; // Parte dopo la '@'

    // Controllo che ci sia testo prima e dopo '@'
    if (empty($nome) || empty($domain)) {
        echo "<script>alert('Errore: L\'email deve avere testo prima e dopo \'@\''); window.history.back();</script>";
        exit;
    }

    // Controllo che il dominio contenga almeno un punto '.'
    if (strpos($domain, '.') === false) {
        echo "<script>alert('Errore: Il dominio dopo \'@\' deve contenere un \'.\''); window.history.back();</script>";
        exit;
    }

    // Divido il dominio per verificare la presenza del TLD
    $domainParts = explode('.', $domain);
    if (count($domainParts) < 2 || empty($domainParts[0]) || empty($domainParts[1])) {
        echo "<script>alert('Errore: Il dominio deve contenere testo valido prima e dopo il \'.\''); window.history.back();</script>";
        exit;
    }
    // Controllo complessità della password
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
    echo "<script>alert('La password deve avere almeno 8 caratteri, una lettera maiuscola, un numero e un carattere speciale.');
    window.history.back();</script>";
    exit;
    }

    // Verifico la corrispondenza delle password
    if ($password !== $confirmPassword) {
        echo "<script>alert('Le password non corrispondono.'); window.history.back();</script>";
        exit;
    }

    // Verifico se l'username è già presente nel database
    $sql_check = "SELECT * FROM utenti WHERE username = $1";
    $result_check = pg_prepare($dbconn, "check_user", $sql_check);
    if (!$result_check) {
        echo "<p>Errore nella preparazione della query di verifica: " . pg_last_error($dbconn) . "</p>";
        exit;
    }

    $result_check = pg_execute($dbconn, "check_user", array($username));
    if (pg_num_rows($result_check) > 0) {
        echo "<script>alert('L\'username è già stato utilizzato. Scegli un altro username.'); window.history.back();</script>";
        exit;
    }

    // Hash della password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    // Query per inserire i dati
    $sql = "INSERT INTO utenti (username,password,email) VALUES ($1, $2, $3)";
    $result = pg_prepare($dbconn, "insert_user", $sql);
    if (!$result) {
        echo "<p>Errore nella preparazione della query di inserimento: " . pg_last_error($dbconn) . "</p>";
        exit;
    }


    $result = pg_execute($dbconn, "insert_user", array($username, $hashed_password,$email ));
    if ($result) {
        header("Location: ../html/home.php");
        $_SESSION['username'] = $username;
    } else {
        echo "<script>alert('L\'email è già stata utilizzato. Scegli un altra email.'); window.history.back();</script>";
    }    
    // Chiudo la connessione al database
    pg_close($dbconn);
}
?>
