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
				<a href="Kairoos_Museum_HOME.php">
					<img src="../assets/IMG/logobiancomuseum.png" alt="logo">
				</a>
				<ul>
					<a href="Kairoos_Museum_HOME.php">
						<li>Home</li>
					</a>
					<a href="Kairoos_Museum_MAPS.php">
						<li>Mappa</li>
					</a>
					<a href="login.php">
						<li>Tickets</li>
					</a>
					<a href="Kairoos_Museum_TOUR.php">
						<li>Tour</li>
					</a>
					<a href="Kairoos_Museum_EVENTI.php">
						<li>Eventi</li>
					</a>
					<a href="Kairoos_Museum_HIGHLIGHTS.php">
						<li>Hightlight</li>
					</a>
					<a href="Kairoos_Museum_CONTATTACI.php">
						<li>Contattaci</li>
					</a>
					<a href="Kairoos_Museum_SHOP.php">
						<li>Shop</li>
					</a>
				</ul>
			</div>
		</div>
	</header>
	<?php

	session_start();

	require_once '../includes/db_config.php';
	if (!isset($_SESSION["email"])) {
		header("Location: login.php");
		exit;
	}

	$email = $_SESSION["email"];
	if ($_SESSION["amministratore"] == 1) {
		$ruolo = "amministratore";
	} else {
		$ruolo = "utente normale";
	}
	$sql4 = "SELECT * FROM dati_form WHERE email = '$email'";
	$risultato4 = mysqli_query($connessione, $sql4) or die("<a href='login.php'>Errore! Torna alla pagina di login</a>");
	$row = mysqli_fetch_assoc($risultato4);
	?>
	<div class="container acc">
		<a href="choise.php">Indietro </a>
	</div>
	<br>
	<div class="account container">
		<b>Nome:</b>
		<p><?= $row["nome"] ?> </p>
		<b>Cognome:</b>
		<p> <?= $row["cognome"] ?></p>
		<b>Email:</b>
		<p><?= $row["email"] ?> </p>
		<b>Età:</b>
		<p><?= $row["età"] ?> </p>
		<b>Id:</b>
		<p> <?= $row["id"] ?> </p>
		<b>Ruolo:</b>
		<p> <?= $ruolo ?></p>
	</div>
	<?php mysqli_close($connessione); ?>
</body>

</html>