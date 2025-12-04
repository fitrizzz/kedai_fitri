<?php
    include("keselamatan.php");
    include("sambungan.php");

    $idpilihan = $_GET["idpilihan"];

    $sql = "delete from pilihan where idpilihan = '$idpilihan'";
    $result = mysqli_query($sambungan, $sql);

    echo "<script>window.location='pilihan_senarai.php'</script>";
?>



