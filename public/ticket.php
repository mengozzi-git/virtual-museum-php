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
					<a href="home.php">
						<li>Home</li>
					</a>
					<a href="maps.php">
						<li>Mappa</li>
					</a>
					<a href="../auth/login.php">
						<li>Tickets</li>
					</a>
					<a href="tours.php">
						<li>Tour</li>
					</a>
					<a href="events.php">
						<li>Eventi</li>
					</a>
					<a href="highlights.php">
						<li>Hightlight</li>
					</a>
					<a href="contact.php">
						<li>Contattaci</li>
					</a>
					<a href="shop.php">
						<li>Shop</li>
					</a>
				</ul>
			</div>
		</div>
	</header>


	<div class="sec-t">
		<div class="moduloticket">

			<form action="../auth/redirect.php" method="POST">
				<p>
					<label for="nome"> Nome </label>

				</p>

				<input type="text" name="nome" value="" size="45" maxlength="45" id="nome" />

				<p>
					<label for="cognome"> Cognome </label>
				</p>


				<input type="text" name="cognome" value="" size="45" maxlength="45" id="cognome" />

				<p>
					<label for="email"> Email </label>
				</p>

				<input class="mail" type="email" name="email" id="email" value="" />

				<p>
					<label for="password"> Password </label>
				</p>

				<input type="password" name="password" id="password" value="" />


				<p>
					<label for="età"> Età </label>
				</p>
				<input type="radio" name="età" value="-18" />
				<p class="t-eta" id="età">Meno di 18 </p>
				<input type="radio" name="età" value="+18" />
				<p class="t-eta" id="età">Piu di 18</p>

				<p>
					<label for="ruolo"> Ruolo </label>
				</p>

				<input type="radio" id="amm" name="amministratore" value="1" />
				<label for="amm">Amministratore</label>
				<input type="radio" id="norm" name="amministratore" value="0" />
				<label for="norm">Utente normale</label>
				<br>
				<input class="btn1" type="submit" value="invia" />
				<input class="btn1" type="reset" value="Cancella" />
			</form>

		</div>
	</div>
</body>

</html>