<html>
	<head>
		<title>Résultat</title>
		<style>
			body {
			    background-color: #4caf50;
			}
		</style>
	</head>
	<body>
		<h2 align=center>Resultat</h2>
		<?php
			$recherche=$_POST["recherche"];
			$motif = array(
				"elfe" => "/^.*el.*$/",
				"enfant" => "/^.*enf.*$/",
				"atelier" => "/^.*ate.*$/",
				"renne" => "/^.*ren.*$/",
				"jouet" => "/^.*jou.*$/",
				"spécialité" => "/^.*spé.*$|^.*spe.*$/",
				"position" => "/^.*pos.*$/",
				"force" => "/^.*force.*$/",
				"addresse" => "/^.*addr.*$/",
				"liste" => "/^.*lis.*$/"
			);

			if(preg_match($motif["liste"], $recherche)){
				echo '<a href="liste.php" style="font-size: 30px;">'."Listes des enfants".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["spécialité"], $recherche)){
				echo '<a href="specialite.php" style="font-size: 30px;">'."Spécialité des elfes".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["addresse"], $recherche)){
				echo '<a href="addresse.php" style="font-size: 30px;">'."Addresse des enfants".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["position"], $recherche)){
				echo '<a href="position.php" style="font-size: 30px;">'."Position des rennes".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["force"], $recherche)){
				echo '<a href="force_de_traction.php" style="font-size: 30px;">'."Force des rennes".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["elfe"], $recherche)){
				echo '<a href="elfe.php" style="font-size: 30px;">'."Elfe".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["enfant"], $recherche)){
				echo '<a href="enfant.php" style="font-size: 30px;">'."Enfant".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["atelier"], $recherche)){
				echo '<a href="atelier.php" style="font-size: 30px;">'."Atelier".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["renne"], $recherche)){
				echo '<a href="renne.php" style="font-size: 30px;">'."Renne".'</a>';
				echo "<br> <br>";
			}
			
			if(preg_match($motif["jouet"], $recherche)){
				echo '<a href="jouet.php" style="font-size: 30px;">'."Jouet".'</a>';
				echo "<br><br>";
			}
			echo '<a href="page.php" style="font-size: 30px;">'."Retour".'</a>';
		?>
	</body>
</html>
