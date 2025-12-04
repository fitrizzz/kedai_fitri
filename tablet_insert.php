<?php
    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php");
    
    if (isset($_POST["submit"])) {
        $idtablet = $_POST["idtablet"];
        $namatablet = $_POST["namatablet"];
        $harga = $_POST["harga"];
		$keterangan = $_POST["keterangan"];


		
		$idpenjual = $_POST["idpenjual"];
		$namafail = $idtablet.".png";
		$sementara =  $_FILES["namafail"]["tmp_name"];
		move_uploaded_file($sementara, "imej/".basename($namafail));
		
	    $sql = "insert into tablet values('$idtablet', '$namatablet', '$keterangan', '$namafail', $harga, '$idpenjual')";
        $result = mysqli_query($sambungan, $sql);
        if ($result == true)
            echo "<br><center>Berjaya tambah</center>";
        else
            echo "<br><center>Ralat : $sql<br>".mysqli_error($sambungan)."</center>";
    }
?>
<br>

<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">
<br>
<div class="animate__animated animate__fadeIn ">
<h3 class="panjang">TAMBAH TABLET</h3>
<form class="panjang" action="tablet_insert.php" method="post" enctype="multipart/form-data">
<table>
	<tr>
		<td>ID Tablet</td>
		<td><input required type="text" name="idtablet"></td>
	</tr>
	<tr>
	<td class="warna">Nama Tablet</td>
		<td><input type="text" name="namatablet"></td>
	</tr>
	<tr>
	<td class="warna">Gambar 500x500</td>
		<td><input type="file" name="namafail" accept=".png"></td>
	</tr>
	<tr>
	<td class="warna">Harga</td>
		<td><input type="text" name="harga"></td>
	</tr>
	<tr>
	<td class="warna">Keterangan</td>
		<td><textarea name="keterangan" cols="24" rows="5"></textarea></td>

	</tr>
<tr>
<td class="warna">Penjual</td>
		<td>
			<select name="idpenjual">

	</script>
</div>
<?php
$sql = "select * from penjual";
$data = mysqli_query($sambungan, $sql);
while($penjual = mysqli_fetch_array($data))
echo "<option value='$penjual[idpenjual]'>$penjual[namapenjual]</option>"

?>


</select>
	</td>
	</tr>
	</table>
	<button class="tambah" type="submit" name="submit">Tambah</button>
</form>
<br>
<?php 
    include("globalback.php");
?>

<?php
include("footer_penjual.php");