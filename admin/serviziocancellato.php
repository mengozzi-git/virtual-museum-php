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

	if (!isset($_SESSION['email'])) {

		header("Location: ../auth/login.php");
	}
	if ($_SESSION['amministratore'] != 1) {

		session_destroy();
		header("Location: ../public/services.php");

	}
	if (!isset($_POST['id'])) {

		header("Location:../auth/login.php");
	}

	$query = "DELETE FROM `servizi` WHERE id=$_POST[id] ";

	$result = mysqli_query($connessione, $query) or die("<a href='../auth/login.php'>Errore! Torna alla pagina di login</a>");

	?>
	<div class="container servcanc">
		<h2>Servizio eliminato con successo !</h2>
		<a href='cancellaservizio.php'> Cancella un altro servizio </a>
		<br>
		<a href='management.php'> Torna indietro </a>
	</div>
</body>
<?php mysqli_close($connessione); ?>

</html>>