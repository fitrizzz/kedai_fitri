<?php
    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php");
    
    if (isset($_POST["submit"])) {
        $idpengguna = $_POST["idpengguna"];
        $password = $_POST["password"];
        $namapengguna = $_POST["namapengguna"];
        
        $sql = "update pengguna
        set password = '$password', namapengguna = '$namapengguna'
        where idpengguna = '$idpengguna'";
        $result = mysqli_query($sambungan, $sql);
        if ($result == true)
            echo "<br><center>Berjaya kemaskini</center>";
        else
            echo "<br><center>Ralat : $sql<br>".mysqli_error($sambungan)."</center>";
    }

    if (isset($_GET["idpengguna"]))
        $idpengguna = $_GET["idpengguna"];
        
    $sql = "select * from pengguna where idpengguna = '$idpengguna' ";
    $result = mysqli_query($sambungan, $sql);
    while($pengguna = mysqli_fetch_array($result)) {
        $namapengguna = $pengguna["namapengguna"];
        $password = $pengguna["password"];
    }

?>

<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">

<h3 class="panjang">KEMASKINI PEMBELI</h3>
<form class="panjang" action="pengguna_update.php" method="post">
    <table>
        <tr>
            <td>ID Pengguna</td>
            <td><input type="text" name="idpengguna" value="<?php echo $idpengguna; ?>"></td>
        </tr>

        <tr>
            <td>Nama Pengguna</td>
            <td><input type="text" name="namapengguna" value="<?php echo $namapengguna; ?>"></td>
        </tr>

        <tr>
            <td>Password</td>
            <td><input type="text" name="password" value="<?php echo $password; ?>"></td>
        </tr>
</table>
    <button class="update" type="submit" name="submit">Update</button>
</form>