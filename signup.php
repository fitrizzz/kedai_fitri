<?php
	include("sambungan.php");
	if(isset($_POST["submit"])) {
		$idpengguna = $_POST["idpengguna"];
		$password = $_POST["password"];
		$namapengguna = $_POST["namapengguna"];
        
		
		
		$sql = "insert into pengguna values('$idpengguna', '$password', '$namapengguna')";
		$result = mysqli_query($sambungan, $sql);
		if ($result)
			echo "<script>alert('Berjaya signup')</script>";
		else
			echo"<script>alert('Tidak berjaya signup')</script>";
		echo"<script>window.location='index.php'</script>";
	}
?>

<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">

<body>
    <br>
    <br>
    <br>
    <br>

<div class="animate__animated animate__tada animate__slow animate__infinite">
    
    <center>
        <img src="imej/tajuk.png" width=600>
    </center>
</div>
<div class="animate__animated animate__zoomInDown">
    <h3 class="panjang">SIGN UP</h3>
    <form class="panjang" action="signup.php" method="post">
        <table>
            <tr>
                <td>ID Pengguna</td>
                <td><input required type="text" name="idpengguna" placeholder="P065" 
                pattern="[A-Z0-9]{4}" oninvalid="this.setCustomValidity('Sila masukkan 4 aksara')" 
                oninput="this.setCustomValidity('')">
                </td>
            </tr>
            <tr>
                <td>Nama Pengguna</td>
                <td><input type="text" name="namapengguna"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="text" name="password"></td>
            </tr>
        </table>
        
        <button class="tambah" type="submit" name="submit">Daftar</button>
        <button class="batal" type="button" onclick="window.location='index.php'">Batal</button>
    </form>
    <br>
<?php 
include("globalback.php");
?>
</div>
