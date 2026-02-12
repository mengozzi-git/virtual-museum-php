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

if(!isset($_SESSION['email'])){
   
    header("Location: ../auth/login.php");
    exit();
}

if($_SESSION['amministratore']!=1){

header("Location: ../auth/choise.php");
exit();
}
?>
<div class="container management">
<h2>Ciao <?php echo $_SESSION['email']; ?>, inserisci un nuovo servizio</h2>
<div class="moduloticket modd">

<form action="inserisciservizio.php" method='POST'>

<label for="tour">Tour:</label><br>
<input type="text" id="tour" name="tour" ><br>

<label for="place">Place:</label><br>
<input type="text" id="place" name="place" ><br>

<label for="guide">Guide:</label><br>
<input type="text" id="guide" name="guide" ><br>

<label for="price">Price:</label><br>
<input type="text" id="price" name="price" ><br>

<input class="bottoneinvia" type="submit" value="Salva Servizio">
</form>
</div>
<div class="mana">
<p><a href='cancellaservizio.php' > Cancella un servizio </a></p>
<p><a href='../auth/choise.php' > Torna indietro </a></p>
</div>
</div>
</body>
</html>