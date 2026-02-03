<?php
session_start();
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="../media/iconeSito/logosito/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Mi adatto alla grandezza del device -->
    <title>Login e Registrazione</title>
    <link rel="stylesheet" href="../css/autentificazione.css">

</head>
<body>

<!-- Contenitore per la sezione di registrazione (inizialmente nascosto) -->
<div class="container" id="register-container">
    <div class="logo">
        <img src="../media/iconeSito/logosito/logo.png" alt="Logo"> <!-- Logo visualizzato sopra il form -->
    </div>
    <h1>Registrazione</h1> <!-- Titolo della sezione -->
    <!-- Form per la registrazione -->
    <form id="register-form" action="../php/inserisci.php" method="POST">
        <div class="form-row">
            <label for="username">Username:</label>
            <!-- Campo per l'inserimento dell'username -->
            <input type="text" id="username" name="username" placeholder="Username" required>
        </div>
        <div class="form-row">
            <label for="email">Email:</label>
            <!-- Campo per l'inserimento dell'email -->
            <input type="email" id="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-row">
            <label for="password">Password:</label>
            <!-- Campo per l'inserimento della password -->
            <input type="password" id="password" name="password" placeholder="Password" required>
        </div>
        <div class="form-row">
            <label for="confirmPassword">Conferma Password:</label>
            <!-- Campo per la conferma della password -->
            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Conferma Password" required>
        </div>
        <!-- Pulsante per inviare il form -->
        <button type="submit">Registrati</button>
    </form>
    <div class="switch">
        <!-- Link per tornare al login -->
        Hai già un account? <a href="accesso.php" id="passa-a-login">Accedi</a>
    </div>
</div>
</body>
</html>
