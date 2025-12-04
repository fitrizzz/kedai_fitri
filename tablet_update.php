<?php 
    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php");
    
    if (isset($_POST["submit"])) {
        $idtablet = $_POST["idtablet"];
        $namatablet = $_POST["namatablet"];
        $harga = $_POST["harga"];
        $keterangan = $_POST["keterangan"];
        $namafail = $idtablet.".png";
        $sementara = $_FILES["namafail"]["tmp_name"];
        move_uploaded_file($sementara, "imej/".basename($namafail));
        
        $sql = "update tablet set namatablet = '$namatablet', gambar = '$namafail', harga = $harga, keterangan = '$keterangan' where idtablet = '$idtablet'";
        $result = mysqli_query($sambungan, $sql);
        if ($result == true)
            echo "<br><center>Berjaya kemaskini</center>";
        else
            echo "<br><center>Ralat : $sql<br>".mysqli_error($sambungan)."</center>";
    }

    if (isset($_GET["idtablet"]))
        $idtablet = $_GET["idtablet"];
        
    $sql = "select * from tablet where idtablet = '$idtablet' ";

    $result = mysqli_query($sambungan, $sql);
    while($tablet = mysqli_fetch_array($result)) {
        $namatablet = $tablet["namatablet"];
        $namafail = $idtablet.".png";
        $harga = $tablet["harga"];
        $keterangan = $tablet["keterangan"];
    }
?>

<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">

<h3 class="panjang">KEMASKINI tablet</h3>
<form class="panjang" action="tablet_update.php" method="post" enctype="multipart/form-data">
    <table>
        <tr>
            <td>ID tablet</td>
            <td><input type="text" name="idtablet" value="<?php echo $idtablet; ?>"></td>
        </tr>
        <tr>
            <td>Nama tablet</td>
            <td><input type="text" name="namatablet" value="<?php echo $namatablet; ?>"></td>
        </tr>
        <tr>
            <td class="warna">Gambar</td>
            <td><input type="file" name="namafail"> <?php echo "<img width=100 src='imej/".$namafail."'>";?>
            </td>
        </tr>
        <tr>
            <td>Harga</td>
            <td><input type="text" name="harga" value="<?php echo $harga; ?>"></td>
        </tr>
        <tr>
            <td>Keterangan</td>
<td><textarea name="keterangan" cols="24" rows="5">
<?php
echo $keterangan;
?></textarea>
</td>
</tr>
</table>
    <button class="update" type="submit" name="submit">Update</button>
    
</form>
