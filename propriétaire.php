<html>
	<h2 align=center>Propriétaire</h2>
	<body>
		<form method="post" action="propriétaire.php">
		<input type="text" name="modele">
		<input type="submit" value="Envoyer" />
		</form><br>
		<?php
			if(isset($_POST["modele"]){
				include "connex.inc.php";
				$idcom=connex("bastienhirard","myparam");
				
			}
		?>	
	</body>
</html>
