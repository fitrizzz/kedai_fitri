<?php
    include("keselamatan.php");
    include("sambungan.php");
    include("penjual_menu.php"); 
?>
<br>
<br>
<br>
<link rel="stylesheet" href="asenarai.css">
<link href="https://fonts.googleapis.com/css2?family=Silkscreen&display=swap" rel="stylesheet">
<br>
<br>
<br>
<table class="penjual">
    <caption>SENARAI NAMA PENJUAL</caption>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Password</th>
        <th colspan="2">Tindakan</th>
    </tr>
    <div>
    <?php
        $sql = "select * from penjual";
        $result = mysqli_query($sambungan, $sql);
        while($penjual = mysqli_fetch_array($result)) {
            $idpenjual = $penjual["idpenjual"];
            echo "<tr> <td>$penjual[idpenjual]</td>
                        <td class='nama'>$penjual[namapenjual]</td>
                        <td>$penjual[password]</td>
                            <td>
                                <a href='penjual_update.php?idpenjual=$penjual[idpenjual]'>
                                    <img src='imej/update1.png'>
                                </a>
                            </td>
                            <td>
                                <a href='javascript:padam(\"$idpenjual\");'>
                                    <img src='imej/delete1.png'>
                                </a>
                            </td>
                        </tr>";
        }
    ?>
    
</table>
<br>
<?php 
    include("globalback.php");
?>
<script>
    function padam(id) {
        if (confirm("Adakah anda ingin padam") == true) {
            window.location = "penjual_delete.php?idpenjual=" + id;
        }
    }
</script>
<br>
<br>
<br>
<br>

<?php
include("footer_penjual.php");
