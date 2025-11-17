<html>
	<head>
    		<title>Résultat enfant</title>
		<link rel="stylesheet" type="text/css" href="fond.css">
	</head>

	<body>
		<h2 align=center> Enfant </h2>
		<form method="post" action="page.php">
            		<input type="submit" value="Retour">
        	</form>
		<?php
		include_once("myparam2.inc.php");
		$dbname='sae3';
		$idconn=@mysqli_connect(MYHOST,MYUSER,MYPASS, $dbname);
		if (!$idconn){
		    echo "Échec de la connexion : ".mysqli_connect_error();
		}
		//echo "Connexion réussi à la base";
		
		$sql="SELECT nomenfant,prenomenfant FROM Enfant";
		$result=mysqli_query($idconn, $sql);
		
		if (mysqli_num_rows($result)>0) {
			echo "<table border='10'>";
			echo "<tr>";
			while ($fieldinfo=mysqli_fetch_field($result)){
				echo "<th>".$fieldinfo->name."</th>";
			}
			echo "</tr>";
			while ($row=mysqli_fetch_assoc($result)){
				echo "<tr>";
				foreach ($row as $val) {
					echo "<td>".$val."</td>";
				}
				echo "</tr>";
			}
			echo "</table>";
			}else {
			    echo "Aucun résultat trouvé";
			}
			echo '<a href="addresse.php" style="font-size: 20px;">'."Addresse des enfants".'</a>';
			echo "<br><br>";
			echo '<a href="liste.php" style="font-size: 20px;">'."Liste des enfants".'</a>';
			echo "<br><br>";
			mysqli_close($idconn);
		?>
	</body>
</html>
