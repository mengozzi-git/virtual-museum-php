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

	require_once 'db_config.php';

	if (!isset($_SESSION["email"])) {

		header("Location:login.php");
		exit;
	}


	if (isset($_GET['id_services'])) {
		$id_services = $_GET['id_services'];
	} else {
		header("Location:cercaservizi.php");
		exit;

	}

	$id = mysqli_real_escape_string($connessione, $_GET['id_services']);

	$query = "SELECT * FROM servizi WHERE id = " . $id;
	$result = mysqli_query($connessione, $query) or die("<a href='login.php'>Errore! Torna alla pagina di login</a>");


	if (mysqli_num_rows($result) == 0) {
		echo "Nessun risultato!";
		echo "<a href='cercaservizi.php'>Torna alla pagina di ricerca</a>";
		exit;
	}

	$servizio = mysqli_fetch_assoc($result);

	?>
	<div class="container servicedet">
		<h2>Ecco il nostro servizio </h2>
		Tour:<p> <br> <?php echo $servizio['tour'] ?></p>
		Place:<p> <br><?php echo $servizio['place'] ?></p>
		Guide:<p><br> <?php echo $servizio['guide'] ?></b></p>
		Price:<p> <br><?php echo $servizio['price'] ?></b></p>
		Descrizione:<p> <br><?php echo $servizio['descrizione'] ?></b>

	</div>
</body>
<?php mysqli_close($connessione); ?>

</html>