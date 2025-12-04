<?php
include("keselamatan.php");
include("sambungan.php");
$idpengguna = $_GET["idpengguna"];
$sql = "delete from pengguna where idpengguna = '$idpengguna' ";
$result = mysqli_query($sambungan, $sql);  
echo 
"<script>window.location='pengguna_senarai.php'</script>";
?>
