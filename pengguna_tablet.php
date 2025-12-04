<?php

include("keselamatan.php");
include("sambungan.php");
include("pengguna_menu.php");
$idpengguna = $_SESSION["idpengguna"];

?>

<link rel="stylesheet" href="asenarai.css">
<link rel="stylesheet" href="abutton.css">
<br>
<br>
<br>
<br>

<div class="carian">
    <form class="carian" action="pengguna_tablet.php" method="post">
        <label>Harga Maksima<input class="carian" type="text" name="maksima"></label>
        <label>Jenama<input class="carian" type="text" name="jenama"></label>
        <button class="cari" type="submit" name="submit">Cari</button>
    </form>
</div>


<table class="tablet">

<?php
    $syarat = "";
    $tajuk = "SEMUA JENAMA";
    if (isset($_POST["submit"])) {
        $jenama = $_POST["jenama"];
        $maksima = $_POST["maksima"];
        if ($jenama != NULL && $maksima == NULL) {
            $tajuk = "JENAMA $jenama";
            $syarat = "where namatablet like '%$jenama%'
			
			";
        }
        else if ($jenama == NULL && $maksima != NULL) {
            $tajuk = "HARGA <= $maksima";
            $syarat = "where harga <= $maksima";
        }
        else if ($jenama != NULL && $maksima != NULL) {
            $tajuk = "JENAMA $jenama DAN HARGA <= $maksima";
            $syarat = "where namatablet like '%$jenama%' and harga <= $maksima";
        }
    }
echo "<caption>SENARAI TABLET $tajuk</caption>";
    
    $sql = "select * from tablet ".$syarat;
    $result = mysqli_query($sambungan, $sql);
    $bilangan = 0;
    while($tablet = mysqli_fetch_array($result)) {

        if ($bilangan % 5 == 0) {
            echo "<tr class='produk'>";
        }
            echo "<td class='produk'>
                <img width=200 src='imej/".$tablet['gambar']."'><br>
                $tablet[namatablet]<br>RM $tablet[harga]<br><br>
                <a class='maklumat' href='tablet_maklumat_pengguna.php?idtablet=$tablet[idtablet]'>
                Maklumat</a>
                <a class='banding' href='pilihan_insert.php?idpengguna=$idpengguna 
                &&idtablet=$tablet[idtablet]'>PILIH</a>
                
            </td>";
            
            $bilangan = $bilangan + 1;
        if ($bilangan % 5 == 0) {
        echo "</tr>";
        }
    } 

?>
</table>

<center>
<?php include("globalback.php");?>
<button class="cetak" onclick="window.print()">Cetak</button>
</center>

<?php
include("footer_pengguna.php");