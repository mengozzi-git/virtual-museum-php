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
					<a href="../public/home.php">
						<li>Home</li>
					</a>
					<a href="../public/maps.php">
						<li>Mappa</li>
					</a>
					<a href="../auth/login.php">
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


	session_start();

	require_once '../includes/db_config.php';

	if ($connessione === false) {
		die("errore di connessione:" . mysqli_connect_error());
	}

	if (!isset($_SESSION['email'])) {
		header("Location: ../auth/login.php");
	}

	if ($_SESSION['amministratore'] != 1) {

		session_destroy();
		header("Location: ../public/services.php");
	}

	if (
		!isset($_POST['tour'])
		or !isset($_POST['place'])
		or !isset($_POST['guide'])
		or !isset($_POST['price'])
		or empty($_POST['tour'])
		or empty($_POST['place'])
		or empty($_POST['guide'])
		or empty($_POST['price'])
	) {
		header("Location: management.php");
		exit();
	}

	$tour = mysqli_real_escape_string($connessione, $_POST["tour"]);
	$place = mysqli_real_escape_string($connessione, $_POST["place"]);
	$guide = mysqli_real_escape_string($connessione, $_POST["guide"]);
	$price = mysqli_real_escape_string($connessione, $_POST["price"]);



	$sql = "INSERT INTO `servizi`(`tour`, `place`, `guide`,`price`) VALUES ('$tour','$place','$guide','$price')";
	$risultato = mysqli_query($connessione, $sql) or die("<a href='../auth/login.php'>Errore! Torna alla pagina di login</a>");

	?>

	<div class="container servcanc">
		<h2>Il servizio è stato aggiunto con successo !</h2>
		<a href='management.php'> Aggiungi un altro servizio </a>
		<br>
		<a href='../auth/choise.php'> Torna indietro </a>
	</div>

</body>

</html>