<?php
    session_start();
    
    include ("sambungan.php");

    if (isset($_POST["submit"])) { //apabila butang submit ditekan maka setkan input dari user ke pb
        $userid = $_POST["userid"]; //input id dari user akan diset kan dlm pb userid 
        $password = $_POST["password"]; //input password darivuser akan diset kan dlm pb password 

        $jumpa = FALSE;
        if ($jumpa == FALSE) {
            $sql = "SELECT * FROM pengguna";
            $result = mysqli_query($sambungan, $sql);
            while($pengguna = mysqli_fetch_array($result)) {
                if ($pengguna["idpengguna"] == $userid && $pengguna["password"] == $password) {
                    $jumpa = TRUE;
                    $_SESSION["idpengguna"] = $pengguna["idpengguna"];
                    $_SESSION["nama"] = $pembeli["namapembeli"];
                    $_SESSION["status"] = "pengguna";
                    break;
                }
            }
        }

        if ($jumpa == FALSE) {
            $sql = "SELECT * FROM penjual";
            $result = mysqli_query($sambungan, $sql);
            while($penjual = mysqli_fetch_array($result)) {
                if ($penjual["idpenjual"] == $userid && $penjual["password"] == $password) {
                    $jumpa = TRUE;
                    $_SESSION["idpengguna"] = $penjual["idpenjual"];
                    $_SESSION["nama"] = $penjual["namapenjual"];
                    $_SESSION["status"] = "penjual";
                    break;
                }
            }
        }

        if ($jumpa == TRUE)
            if ($_SESSION["status"] == "pengguna")
                header("Location: pengguna_homee.php");
            else if ($_SESSION["status"] == "penjual")
                header("Location: penjual_home.php");
        else
            echo "window.location='index.php'";

echo "<script>alert('kesalahan pada username atau password');</script>";
    }
?>

<link rel="stylesheet" href="abutton.css">
<link rel="stylesheet" href="aborang.css">

<div class="animate__animated animate__tada animate__slow animate__infinite">
<center>
<!--	tajuk gambar-->
    <img class="tajuk" src="imej/tajuk.png" width=600>
</center>
</div>

</div>
<div class="animate__animated animate__zoomInDown ">
<h3 class="pendek">LOG IN</h3>
<form class="pendek" action="index.php" method="post">
    <table>
        <tr>
            <!-- <td><img src="imej/user.png"></td> -->
            <td><input type="text" name="userid" placeholder="id anda" required type="text" 
            pattern="[A-Z0-9]{4}" oninvalid="this.setCustomValidity('Sila masukkan 4 aksara')" 
                oninput="this.setCustomValidity('')"></td>
        </tr>
        <tr>
            <!-- <td class="warna"><img src="imej/lock1.png"></td> -->
            <td><input type="text" name="password" placeholder="password"></td>
        </tr>
    </table>
    <button class="login" type="submit" name="submit">Login</button>
    <button class="signup" type="button" onclick="window.location='signup.php'">Sign Up</button>
    <!-- <h5>Mahu Jadi Penjual Kami?<a href="signup_penjual.php"><br>Daftar Penjual</a></h5> -->
</form> 
<br>  
<?php 
    include("globalback.php");
?>
</div>
