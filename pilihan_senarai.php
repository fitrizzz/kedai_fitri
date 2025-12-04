<?php

	include("keselamatan.php");
	include("sambungan.php");
	include("pengguna_menu.php");
$idpengguna = $_SESSION["idpengguna"];
?>

<link rel="stylesheet" href="asenarai.css">
<link rel="stylesheet" href="abutton.css">




<table>
	<caption>SENARAI TABLET</caption>
		<br>
		<br>
		<br>
		<br>
		<tr>
			<th>ID</th>
			<th>Nama</th>
			<th>Gambar</th>
			<th>Keterangan</th>
			<th>Harga</th>
			<th>Tindakan</th>
		</tr>
	
<?php
$sql = "select * from pilihan join tablet on pilihan.idtablet = tablet.idtablet where idpengguna = '$idpengguna'
";

$result = mysqli_query($sambungan, $sql);
while($tablet = mysqli_fetch_array($result))
{
echo "<tr>
	<td>$tablet[idtablet]</td>
	<td>$tablet[namatablet]</td>
	<td><img width=150 src='imej/$tablet[gambar]'></td>
	<td>$tablet[keterangan]</td>
	<td>RM $tablet[harga]</td>
	<td> <a href='pilihan_delete.php?idpilihan=$tablet[idpilihan]'>
		<img src='imej/delete1.png'>
		</a>
	</td>
</tr>";
}
?>

</table>


<center>
<?php 
include("globalback.php");
?>
<button class="cetak" onclick="window.print()">Cetak</button>
</center>

<br>
<?php
include("footer_pengguna.php");

