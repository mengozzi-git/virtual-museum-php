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

	?>

	<div class="container cerca">
		<p><a href="choise.php">Torna indietro</a></p>
		<h1>Ricerca Servizio</h1>
		<div class="moduloticket modd">
			<form action='services.php' method="GET">
				<span>Ricerca per luogo virtuale</span>
				<input type="text" name="place" placeholder="luogo virtuale da visitare">
				<button type="submit">Cerca</button>
			</form>


			<br>

			<form action='services.php' method="GET">
				<span>Ricerca per prezzo</span>
				<input type="text" name="price" placeholder="prezzo in dollari">
				<button type="submit">Cerca</button>
			</form>
		</div>
	</div>
</body>
<?php mysqli_close($connessione); ?>

</html>