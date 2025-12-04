<?php
    include("keselamatan.php");
    include("sambungan.php");

    $idtablet = $_GET["idtablet"];

    $sql = "delete from tablet where idtablet = '$idtablet' ";
    $result = mysqli_query($sambungan, $sql);

    echo "<script>window.location='tablet_senarai.php'</script>";
?>