<!doctype html>
<html lang="it">

<head>
	<meta charset="UTF-8">
	<title>Ticket</title>
	<link href="../assets/CSS/style.css" rel="stylesheet" type="text/css">
</head>

<body>
	<header>
		<div class="bg">
			<div class="container hdr">
				<a href="../index.php">
					<img src="../assets/IMG/logobiancomuseum.png" alt="logo">
				</a>
				<ul>
					<a href="../public/home.php">
						<li>Home</li>
					</a>
					<a href="../public/maps.php">
						<li>Mappa</li>
					</a>
					<a href="login.php">
						<li>Tickets</li>
					</a>
					<a href="../public/tours.php">
						<li>Tour</li>
					</a>
					<a href="../public/events.php">
						<li>Eventi</li>
					</a>
					<a href="../public/highlights.php">
						<li>Hightlight</li>
					</a>
					<a href="../public/contact.php">
						<li>Contattaci</li>
					</a>
					<a href="../public/shop.php">
						<li>Shop</li>
					</a>
				</ul>
			</div>
		</div>
	</header>
	<?php

	require_once '../includes/db_config.php';

	if (
		!isset($_POST['nome'])
		or !isset($_POST['cognome'])
		or !isset($_POST['email'])
		or !isset($_POST['password'])
		or !isset($_POST['età'])
		or !isset($_POST["amministratore"])
		or empty($_POST['nome'])
		or empty($_POST['cognome'])
		or empty($_POST['email'])
		or empty($_POST['password'])
		or empty($_POST['età'])
	) {
		echo "<a href='../public/ticket.php'>Errore durante l'inserimento dei dati ! Riprovare l'inserimento</a>";
		exit;
	}

	$nome = $connessione->real_escape_string($_REQUEST['nome']);
	$cognome = $connessione->real_escape_string($_REQUEST['cognome']);
	$email = $connessione->real_escape_string($_REQUEST['email']);
	$password = $connessione->real_escape_string($_REQUEST['password']);
	$età = $connessione->real_escape_string($_REQUEST['età']);
	$amministratore = $connessione->real_escape_string($_REQUEST['amministratore']);
	$sql = "INSERT INTO dati_form (nome, cognome, email, password, età,amministratore)VALUES('$nome','$cognome', '$email','$password','$età', '$amministratore')";

	$sql1 = "SELECT * FROM dati_form WHERE email = '$email'";
	$risultato1 = mysqli_query($connessione, $sql1) or die("<a href='../public/ticket.php'>Errore! Torna alla pagina di registrazione</a>");
	if (mysqli_num_rows($risultato1) > 0) {
		echo "<a href='../public/ticket.php'>Esiste già un utente che utilizza questa mail! Riprova </a>";
		exit;
	}
	if ($amministratore == 1) {
		$sql2 = "SELECT * FROM dati_form WHERE amministratore = 1";
		$risultato2 = mysqli_query($connessione, $sql2) or die("<a href='../public/ticket.php'>Errore! Torna alla pagina di login</a>");
		if (mysqli_num_rows($risultato2) > 3) {
			echo "<a href='../public/ticket.php'>Numero massimo di amministratori raggiunto (3)! Torna alla pagina di registrazione</a>";
			exit;
		}
	}
	if ($connessione->query($sql) === true) {
		echo "inserimento riuscito";
	} else {
		echo "ops qualcosa è andato storto durante l'inserimento" . $connessione->error;
	}
	mysqli_close($connessione);
	?>

</body>

</html>