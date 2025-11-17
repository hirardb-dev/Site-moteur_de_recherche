<html>
	<body>
		lalai
		<?php
		include_once("myparam2.inc.php");
		$dbname='sae3';
		$conn=@mysqli_connect(MYHOST,MYUSER,MYPASS, $dbname);
		if (!$conn) {
		    die("Échec de la connexion : " . mysqli_connect_error());
		}
		echo "Connexion réussi à la base";
		?>
	</body>
</html>
