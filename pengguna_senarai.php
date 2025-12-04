<?php
    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php");
?>
<link rel="stylesheet" href="asenarai.css">
<br>
<br>
<br>
<br>
<br>
<br>

<table class="pembeli">
    <caption>SENARAI NAMA PENGGUNA</caption>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Password</th>
        <th colspan="2">Tindakan</th>
    </tr>
    
    <?php
    
        $sql = "select * from pengguna";
        $result = mysqli_query($sambungan, $sql);
        while($pengguna = mysqli_fetch_array($result)) {
            $idpengguna = $pengguna["idpengguna"];
            echo "<tr> <td>$pengguna[idpengguna]</td>
                <td class='nama'>$pengguna[namapengguna]</td>
                <td>$pengguna[password]</td>
                 <td>
                    <a href='pengguna_update.php?idpengguna=$idpengguna'>
                        <img src='imej/update1.png'>
                    </a>
                 </td>
                 <td>
                    <a href='javascript:padam(\"$idpengguna\");'>
                        <img src='imej/delete1.png'>
                    </a>
                 </td>
                 </tr>";
        }
    ?>
</table>

<script>
    function padam(id) {
        if (confirm("Adakah anda ingin padam") == true) {
            window.location="pengguna_delete.php?idpengguna=" + id;
        }
    }
</script>
<br>
<?php 
    include("globalback.php");
?>
<br>
<br>
<?php
include("footer_penjual.php");