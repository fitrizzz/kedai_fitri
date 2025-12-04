<?php
    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php");
?>

<link rel="stylesheet" href="asenarai.css">
<link rel="stylesheet" href="abutton.css">
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<div class="carian">
    <form class="carian" action="tablet_senarai.php" method="post">
        <label>Harga Maksima<input class="carian" type="text" name="maksima"></label>
        <label>Jenama<input class="carian" type="text" name="jenama"></label>
        <button class="cari" type="submit" name="submit">Cari</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Gambar</th>
        <th>Keterangan</th>
        <th>Harga</th>
        <th colspan="3">Tindakan</th>
    </tr>
    
    <?php
        $syarat = "";
        $tajuk = "SEMUA JENAMA";
        if (isset($_POST["submit"])) {
            $jenama = $_POST["jenama"];
            $maksima = $_POST["maksima"];
            if ($jenama != NULL && $maksima == NULL) {
                $tajuk = "JENAMA $jenama";
                $syarat = "where namatablet like '%$jenama%'";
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
        echo "<caption>SENARAI PRODUK $tajuk</caption>";
            
        $sql = "select * from tablet ".$syarat;
        $result = mysqli_query($sambungan, $sql);
        while($tablet = mysqli_fetch_array($result)) {
            $idtablet = $tablet["idtablet"];
            echo "<tr> <td>$tablet[idtablet]</td>
            <td>$tablet[namatablet]</td>
            <td><img width= 100 src= 'imej/$tablet[gambar]'></td>
            <td>$tablet[keterangan]</td>
            <td>RM $tablet[harga]</td>
            <td>
                <a href='tablet_update.php?idtablet=$idtablet' title='update'>
                    <img src='imej/update1.png'>
                </a>
            </td>
            <td>
                <a href='javascript:padam(\"$idtablet\");' title='delete'>
                    <img src='imej/delete1.png'>
                </a>
            </td>
            <td>
                <a href='tablet_maklumat_penjual.php?idtablet=$idtablet' title='maklumat'>
                    <img src='imej/info1.png'>
                </a>
            </td>
        </tr>";
        }
    ?>
</table>
<center>
    <br>
    <?php 
    include("globalback.php");
    ?>
    <button class="cetak" onclick="window.print()">Cetak</button>
</center>

<script>
    function padam(id) {
        if (confirm("Adakah anda ingin padam") == true) {
            window.location = "tablet_delete.php?idtablet=" + id;
        }
    }
</script>

<?php
include("footer_penjual.php");