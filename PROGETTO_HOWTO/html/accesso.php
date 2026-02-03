<?php
// Avvia la sessione PHP per mantenere i dati tra le pagine
session_start();
// Controlla se la variabile di sessione 'username' è impostata e, se sì, la assegna a una variabile locale
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> <!-- Definizione della codifica dei caratteri -->
    <link rel="icon" type="image/x-icon" href="../media/iconeSito/logosito/logo.png"> <!-- Link all'icona -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Adattamento ai dispositivi responsive(mobili) -->
    <title>Login e Registrazione</title> <!-- Titolo della pagina -->
    <link rel="stylesheet" href="../css/autentificazione.css"> <!-- Collegamento al file CSS -->
</head>
<body>

<!-- Contenitore per la sezione di login -->
<div class="container" id="login-container">
    <div class="logo">
        <!-- Logo visualizzato sopra il form -->
        <img src="../media/iconeSito/logosito/logo.png" alt="Logo">
    </div>
    <h1>Login</h1> <!-- Titolo della sezione -->
    <!-- Form per il login -->
    <form id="login-form" action="../php/login.php" method="POST">
        <div class="form-row">
            <label for="usernameLog">Username:</label>
            <!-- Campo per l'inserimento dell'username -->
            <input type="text" id="usernameLog" name="usernameLog" placeholder="Username" required>
        </div>
        <div class="form-row">
            <label for="passwordLog">Password:</label>
            <!-- Campo per l'inserimento della password -->
            <input type="password" id="passwordLog" name="passwordLog" placeholder="Password" required>
        </div>
        <!-- Pulsante per inviare il form -->
        <button type="submit" name="login">Accedi</button>
    </form>
    <div class="switch">
        <!-- Link per passare alla registrazione -->
        Non hai un account? <a href="register.php" id="passa-a-registrati">Registrati</a>
    </div>
</div>
</body>
</html>
