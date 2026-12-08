

<?php
include('header.php');

$serverName= "localhost";
$databaseUser= "root";
$databasePassword= "root";
$databaseName= "giants_statistieken";
$conn = new mysqli($serverName, $databaseUser, $databasePassword, $databaseName);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


?>
</div>

<?php 
$wedstrijden = '';
$seizoen = '';
$wedstrijd = '';


if ($_GET["seizoen"] && $_GET["wedstrijd"]) {
    $seizoen = $_GET["seizoen"];
    $wedstrijd = $_GET['wedstrijd'];
   
    $spelers = $conn->query("SELECT * FROM wedstrijd_speler WHERE W_ID = $wedstrijd");
?>
   

   <section class="wedstrijd">

        <?php
        $totalPoints = 0;
        if ($spelers->num_rows> 0) {
            while ($resultRow = $spelers->fetch_assoc()) {
                $totalPoints += $resultRow['punten'];

                $spelerId = $resultRow['S_ID'];
                $naam = $conn->query("SELECT naam, nummer FROM speler WHERE ID = $spelerId");
                if ($naam->num_rows> 0) {
                    while ($spelerRow = $naam->fetch_assoc()) {
                        ?>

                            <p style="border: 1px solid white; color:#FFF;">
                                <?php echo $spelerRow['naam']; ?> - #<?php echo $spelerRow['nummer']; ?><br/>
                                Punten: <?php echo $resultRow['punten']; ?><br/>
                                Rebounds: <?php echo $resultRow['rebounds']; ?><br/>
                                Assists: <?php echo $resultRow['assists']; ?><br/>
                            </p><br/>
                        <?php
                    }
                }
            }

            echo '<h1>Totaal: '.$totalPoints.'</h1>';
        }

        ?>

   </section>



<?php
} elseif ($_GET["seizoen"]) {
    $seizoen = $_GET["seizoen"];
    $wedstrijden = $conn->query("SELECT * FROM wedstrijd WHERE seizoen = $seizoen ");

    ?>
<section class="seasons" style="color: #FFF;">

<?php

if (!empty($wedstrijden) && $wedstrijden->num_rows > 0) {
  // Output data of each row
  while($row = $wedstrijden->fetch_assoc()) {
  
    ?>
    <a href="wedstrijden.php?seizoen=<?php echo $seizoen; ?>&wedstrijd=<?php echo $row["ID"] ?>"><?php echo $row["naam"]; ?></a>
    <?php
  }
}
}
?>

</section>


