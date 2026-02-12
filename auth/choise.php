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
	session_start();

	require_once '../includes/db_config.php';
	if (!isset($_SESSION["email"])) {
		if (
			!isset($_POST["email"]) || empty($_POST["email"])
			&& !isset($_POST["password"]) || empty($_POST["password"])
		) {
			header("Location:login.php");
			exit;
		} else {
			$email = mysqli_real_escape_string($connessione, $_POST["email"]);
			$password = mysqli_real_escape_string($connessione, $_POST["password"]);

			$sql3 = "SELECT email, amministratore FROM dati_form WHERE email = '$email' AND password='$password'";
			$risultato3 = mysqli_query($connessione, $sql3) or die("<a href='login.php'>Errore! Torna alla pagina di login</a>");
			if (mysqli_num_rows($risultato3) > 0) {
				$row = mysqli_fetch_assoc($risultato3);
				$_SESSION['email'] = $row['email'];
				$_SESSION['amministratore'] = $row['amministratore'];
				mysqli_close($connessione);

			} else {

				echo "<a style='color:#fff'href='login.php'>Credenziali errate! Torna alla pagina di login</a>";
				exit;
			}
		}
	}
	?>


	<section>
		<div class="testo-choise">
			<h1 style="color:#fff; text-align:center;"> Benvenuto <b
					style="color: rgba(192,0,255,1);"><?= $_SESSION["email"] ?></b></h1>
			<p style="color:#fff ;">Clicca qui per visualizzare il tuo <a style="color:rgba(192,0,255,1);"
					href='account.php'> Profilo </a></p>
			<p style="color:#fff ;">Clicca qui per visualizzare i nostri servizi <a style="color:rgba(192,0,255,1);"
					href='services.php'> Servizi </a> </p>
			<p style="color:#fff ;">Clicca qui per cercare tra i nostri servizi <a style="color:rgba(192,0,255,1);"
					href='cercaservizi.php'> Ricerca servizi </a> </p>
			<p style="color:#fff ;">Sei un amministratore? <a style="color:rgba(192,0,255,1);" href='management.php'>
					Clicca qui </a></p>
			<p style="color:#fff ;"><a style="color:rgba(192,0,255,1);" href='logout.php'> Logout </a></p>
		</div>
	</section>
</body>

</html>