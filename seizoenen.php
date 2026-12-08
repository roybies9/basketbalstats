

<?php
include('header.php');


$serverName= "localhost";
$databaseUser= "root";
$databasePassword= "root";
$databaseName= "giants_statistieken";

$conn = new mysqli($serverName, $databaseUser, $databasePassword, $databaseName);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$seizoenen = $conn->query("SELECT * FROM seizoen");



?>
</div>


<section class="seasons" style="color: #FFF;">

<?php
// Process the result set
if ($seizoenen->num_rows > 0) {
  // Output data of each row
  while($row = $seizoenen->fetch_assoc()) {
?>
<a href= "wedstrijden.php?seizoen=<?php echo $row["ID"]; ?>"><?php echo $row["titel"]; ?></a>

<?php
    
  }
} else {
  echo "0 results";
}

?>

</section>