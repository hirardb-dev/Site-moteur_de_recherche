<html>
	<head>
    		<title>Résultat liste </title>
		<link rel="stylesheet" type="text/css" href="fond.css">
	</head>

	<body>
		<h2 align=center> Listes des enfants </h2>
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
		
		$sql="SELECT nomenfant,nomjouet FROM A_une_liste a,Enfant e,Jouet j WHERE e.Idenfant=a.Idenfant AND a.Idjouet=j.Idjouet ORDER BY nomenfant";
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
			mysqli_close($idconn);
		?>
	</body>
</html>
