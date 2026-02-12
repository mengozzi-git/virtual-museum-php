<!doctype html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Ticket</title>
<link href="CSS/style.css" rel="stylesheet" type="text/css">
</head>

<body>
<header>
<div class="bg">
	<div class="container hdr">
		<a href="Kairoos_Museum_HOME.php">
			<img src="IMG/logobiancomuseum.png" alt="logo">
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
    session_unset();   
    session_destroy();  

    header("Location: login.php");
?>