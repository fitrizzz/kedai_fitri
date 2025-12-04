<?php
    include("keselamatan.php");
    include("sambungan.php");

    $status = $_SESSION["status"];
    if ($status == "pengguna")
        include("pengguna_menu.php");


        
    if ($status == "penjual")
        include("penjual_menu.php");
        

    if (isset($_GET["idtablet"]))


        $idtablet = $_GET["idtablet"];
    
    $sql = "select * from tablet where idtablet = '$idtablet'";

    $result = mysqli_query($sambungan, $sql);
    while($tablet = mysqli_fetch_array($result)) {
        $gambar = $idtablet.".png";
        $namatablet = $tablet["namatablet"];
        $harga = $tablet["harga"];
        $keterangan = $tablet["keterangan"]; 
    }
?>

<link rel="stylesheet" href="asenarai.css">
<link rel="stylesheet" href="abutton.css">
<br>
<br>
<br>
<table class="maklumat">
    <caption>MAKLUMAT PRODUK</caption>
    <tr>
        <th>Perkara</th>
        <th>Maklumat</th>
    </tr>
    <tr>
        <td class="maklumat">ID Produk</td>
        <td class="maklumat"><?php echo $idtablet; ?></td>
    </tr>
    <tr>
        <td class="maklumat">Gambar</td>
        <td class="maklumat"><?php echo "<img width=300 src='imej/".$gambar."'>";?></td>
    </tr>
        <tr>
        <td class="maklumat">Nama</td>
        <td class="maklumat"><?php echo $namatablet; ?></td>
    </tr>
        <tr>
        <td class="maklumat">Harga</td>
        <td class="maklumat">RM <?php echo $harga; ?></td>
    </tr>
        <tr>
        <td class="maklumat">Keterangan</td>
        <td class="maklumat"><?php echo $keterangan; ?></td>
    </tr>
</table>

<center>
<?php 
include("globalback.php");
?>
<button class="cetak" onclick="window.print()">Cetak</button>
<!-- Tambahkan butang "Kembali" ke halaman -->
<button class="back" onclick="goBack()">Kembali</button>

<!-- Script JavaScript untuk kembali ke halaman sebelumnya -->
<script>
function goBack() {
  window.history.back();
}
</script>
</center>

<br>
<br>
<br>
<?php
include("footer_pengguna.php");