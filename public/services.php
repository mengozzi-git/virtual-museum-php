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

    require_once '../includes/db_config.php';

    if (!isset($_SESSION["email"])) {
        header("Location:../auth/login.php");
        exit;
    }


    $result = null;

    if (!isset($_GET['place']) && !isset($_GET['price'])) {

        $query = "SELECT * FROM servizi";
        $result = mysqli_query($connessione, $query) or die("<a href='login.php'>Errore! Torna alla pagina di login</a>");
    } else if (isset($_GET['place'])) {
        $place = mysqli_real_escape_string($connessione, $_GET["place"]);
        $query = "SELECT * FROM servizi WHERE place like '%$place%'";
        $result = mysqli_query($connessione, $query) or die("<a href='login.php'>Errore! Torna alla pagina di login</a>");

    } else if (isset($_GET['price'])) {
        $price = mysqli_real_escape_string($connessione, $_GET["price"]);
        $query = "SELECT * FROM servizi WHERE price like '%$price%'";
        $result = mysqli_query($connessione, $query) or die("<a href='login.php'>Errore! Torna alla pagina di login</a>");
    }

    if (mysqli_num_rows($result) == 0) {
        echo "Nessun risultato per questa ricerca</br></br>";
        echo "<a href='choise.php'>Torna indietro</a>";
        exit;
    }
    ?>
    <div class="service container">
        <p><a href="choise.php">Torna indietro</a></p>
        <h2>Ecco tutti i servizi</h2>
    </div>
    <div class="container">
        <table>
            <tr>
                <th>Tour</th>
                <th>Place</th>
                <th>Giude</th>
                <th>Price</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><a href="services_details.php?id_services=<?php echo $row['id'] ?>">
                            <?php echo $row['tour'] ?></a></td>
                    <td> <?php echo $row['place'] ?></td>
                    <td> <?php echo $row['guide'] ?></td>
                    <td> <?php echo $row['price'] ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
<?php mysqli_close($connessione); ?>

</html>