<html>
	<body>
		<h2 align=center> matrice symetrique </h2>
		<?php
			if(isset($_POST['lignes'])) {
				$tab_lignes=explode("\n", $_POST['lignes']);
				$dim=count($tab_lignes);
				for ($i=0; $i<$dim; ++$i)
					$matrice[$i]=explode(",", trim($tab_lignes[$i]));
				include 'verif_matrice.php';
				$carre=isCarre($matrice);
				$sym=isSymetrique($matrice);
				if($carre){
					if($sym){
						echo "<table border=\"11\">";
						for($i=0;$i<$dim;$i++){
							echo  "<tr>";
							for($j=0;$j<count($matrice[$i]);$j++){
								echo '<td>'.$matrice[$i][$j].'</td>';
							}
							echo "</tr>";
						}
						echo "</table>";
					}
				}
			else echo 'la matrice n\'est pas carrée<br>' ;
			}
		?>
		<h3> Donnez une autre matrice : </h3>
		<form action="symetrie.php" method="POST">
			ligne par ligne <br>
			en separant les entiers par une virgule<br>
			<textarea name="lignes" cols="40" rows="6"></textarea>
			<input type="submit" value="verifier" >
		</form>
	</body>
</html>
