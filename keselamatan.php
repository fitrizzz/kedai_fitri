<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
	
</body>
</html>


<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
	}

	if (!isset($_SESSION["idpengguna"])) {
		echo "<script>window.location='logout.php'</script>";
	}
?>