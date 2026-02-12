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
	if (isset($_SESSION["email"])) {
		header("Location: choise.php");
		exit;
	}
	?>
	<div class="sec-t">
		<div class="moduloticket">

			<form action="choise.php" method="POST">

				<p>
					<label for="email"> Email </label>
				</p>

				<input class="mail" type="email" name="email" id="email" value="" />

				<p>
					<label for="password"> Password </label>
				</p>

				<input type="password" name="password" id="password" value="" />


				<br>
				<input class="btn1" type="submit" value="Accedi" />
				<a href="../public/ticket.php">
					<input class="btn1" type="button" value="Registrati" />
			</form>

		</div>

	</div>
</body>

</html>