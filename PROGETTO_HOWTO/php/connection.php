<?php
	require_once "howto.php";
	//CONNESSIONE AL DB
	$db = pg_connect($connection_string) or die('Impossibile connetersi al database: ' . pg_last_error()); 
?>
<html>
	<head>
		<title>Connessione Database</title>
	</head>
	<body>
		<?php
			echo "<p>Connessione al database riuscita</p>";
			pg_close($db);
		?>	
	</body>
</html>