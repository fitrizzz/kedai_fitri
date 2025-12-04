<?php 


    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php");

    if (isset($_POST["submit"])) {
        $idpengguna = $_POST["idpengguna"];
        $password = $_POST["password"];
        $namapengguna = $_POST["namapengguna"];
        
        $sql = "insert into pengguna values('$idpengguna', '$password', '$namapengguna')";
        $result = mysqli_query($sambungan, $sql);
        if ($result == true)
			echo "<br><center>Berjaya tambah</center>";

        else
            echo "<br><center>Ralat : $sql<br>.mysqli_error($sambungan)"."</center>";
    }
?>
<br>
<br>
<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">
<div class="animate__animated animate__fadeIn ">
	
<h3 class="panjang">TAMBAH PENGGUNA</h3>
    <form class="panjang" action="pengguna_insert.php" method="post">
        <table>
           <tr>
               <td class="warna">ID PENGGUNA</td>
               <td><input required type="text" name="idpengguna" placeholder="cth: P065" pattern="[A-Z0-9]{4}" oninvalid="this.setCustomValidity('Sila masukkan 4 aksara')" oninput="this.setCustomValidity('')">
</td>
          
		    </tr>
            <tr>
					<td class="warna">Nama PENGGUNA</td>
					<td><input type="text" name="namapengguna" placeholder="cth: Hajar"></td>
			</tr>
			<tr>
				<td class="warna">Password</td>
				<td><input type="text" name="password" placeholder="cth: 123"></td>
			</tr>
		</table>
		<button class="tambah" type="submit" name="submit">Tambah</button>
	</form>
	<center>
		<button class="biru" onclick="tukar_warna(0)">Biru</button>
		<button class="hijau" onclick="tukar_warna(1)">Hijau</button>
		<button class="merah" onclick="tukar_warna(2)">Merah</button>
		<button class="hitam" onclick="tukar_warna(3)">Hitam</button>
		<br>
		<br>
		<?php 
		include("globalback.php");
		?>
	</center>
	
	<script>
		function tukar_warna(n) {
			var warna = ["cyan", "chartreuse", "crimson", "Black"];
			var teks = document.getElementsByClassName("warna");
			for(var i=0; i<teks.length; i++)
				teks[i].style.color=warna[n];
		}
	</script>
	</div>

<?php
include("footer_penjual.php");