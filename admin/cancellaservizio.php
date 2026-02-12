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
        header("Location: ../auth/login.php");
    }
    $query = "SELECT id,tour,place,guide,price FROM `servizi` ";
    $result = mysqli_query($connessione, $query) or die("<a href='../auth/login.php'>Errore! Torna alla pagina di login</a>"); ?>
    <div class="container cancella">
        <h2>Ciao <?php echo $_SESSION['email']; ?>! Qui puoi cancellare un servizio attivo.</h2>
    </div>
    <table>
        <tr>
            <th>
                Tour
            </th>
            <th>
                Place
            </th>
            <th>
                Guide
            </th>
            <th>
                Price
            </th>
        </tr>
        <?php foreach ($result as $riga) { ?>

            <form method='post' action='serviziocancellato.php'>
                <tr>
                    <td>
                        <?php echo $riga['tour']; ?>
                    </td>
                    <td>
                        <?php echo $riga['place']; ?>
                    </td>
                    <td>
                        <?php echo $riga['guide']; ?>
                    </td>
                    <td>
                        <?php echo $riga['price']; ?>
                    </td>
                    <td>
                        <input type='hidden' value='<?php echo $riga['id']; ?>' name='id'>
                        <input class="btn2" type="submit" value="elimina">
                    </td>
                </tr>
            </form>
        <?php } ?>
    </table>
    <div class="container servcanc">

        <a href='management.php'> Torna indietro </a>
        <?php mysqli_close($connessione); ?>

</body>

</html>