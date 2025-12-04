<?php

include("keselamatan.php");
    include("sambungan.php");
    include("pengguna_menu.php");
    $idpengguna = $_GET["idpengguna"];
    $idtablet = $_GET["idtablet"];

    $result = mysqli_query($sambungan, "SELECT * FROM pilihan WHERE idpengguna = '$idpengguna' ");
    $bil_rekod = mysqli_num_rows($result);

    if (isset($_GET["idtablet"])) {
        if ($bil_rekod < 100) {
            $sql = "insert into pilihan values(NULL, '$idpengguna', '$idtablet')";            
            $result = mysqli_query($sambungan, $sql);
            if ($result == true)
                echo "<script>alert('Item berjaya ditambah dalam senarai pilihan')</script>";
            else
                echo "<br><center>Ralat : $sql<br>".mysqli_error($sambungan)."</center>";
        }
        
        else
            echo "<script> alert('Maksima 5 item sahaja dibenarkan...sila delete')</script>";
    }
    echo "<script>window.location='pilihan_senarai.php'</script>";
?>
