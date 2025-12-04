<?php 

    include("keselamatan.php");
    include("sambungan.php"); 
    include("penjual_menu.php");

    if (isset($_POST["submit"])) {
        $namajadual = $_POST["namajadual"];
        $namafail = $_FILES["namafail"]["name"];
        $sementara = $_FILES["namafail"]["tmp_name"];
        move_uploaded_file($sementara, $namafail);

        $fail = fopen($namafail, "r");
        while (!feof($fail)) {
            $medan = explode(",", fgets($fail));
            $berjaya = false;

            if (strtolower($namajadual) === "pengguna") {
                $idpengguna = $medan[0];
                $password = $medan[1];
                $namapengguna = $medan[2];
                $sql = "insert into pengguna values('$idpengguna', '$password', '$namapengguna')";
                if (mysqli_query($sambungan, $sql))
                    $berjaya = true; 
                else
                    echo "<br><center>Ralat: $sql<br>".mysqli_error($sambungan)."</center>";
            }

            if (strtolower($namajadual) === "penjual") {
                $idpenjual = $medan[0];
                $password = $medan[1];
                $namapenjual = $medan[2];
                $sql = "insert into penjual values('$idpenjual', '$password', '$namapenjual')";
                if (mysqli_query($sambungan, $sql))
                    $berjaya = true;
                else 
                    echo "<br><center>Ralat: $sql<br>".mysqli_error($sambungan)."</center>";
            }
        }

        if ($berjaya == true) 
            echo "<script>alert('Rekod berjaya di import');</script>";
        else
            echo "<script>alert('Rekod tidak berjaya di import');</script>";
        mysqli_close($sambungan);
    }
?>
<br>
<br>
<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">
<div class="animate__animated animate__fadeIn ">
<h3 class="panjang">IMPORT DATA</h3>
<form class="panjang" action="import.php" method="post" enctype="multipart/form-data" class="import">
<table>
    <tr>
		<td>Jadual</td>
			<td>
				<select name="namajadual">
					<option>pengguna</option>
					<option>penjual</option>
			</select>
			</td>
		</tr>
		<tr>
			<td>Nama fail</td>
			<td><input type="file" name="namafail" accept=".txt"></td>
		</tr>
	</table>
	<button class="import" type="submit" name="submit">Import</button>
</form>
<br>
<?php 
    include("globalback.php");
?>
</div>
<br>
<?php
include("footer_penjual.php");