<html>
	<h2 align=center>Liens cliquables</h2>
	<body>
		<form method="post" action="lien.php">
		<textarea name="phrase" rows="3" cols="50">
		</textarea>
		<input type="submit" value="Envoyer" />
		</form><br>
		
		<?php
			if(isset($_POST["phrase"])){
				clic($_POST["phrase"]);
			}
			
			function clic($phrase){
				$motif="/^(http|https):\/\/.*$/";
				$liens=explode("#",$phrase);
				for($i=1;$i<count($liens);$i=$i+2){
					if(preg_match($motif,$liens[$i])){
						echo "<br>";
						echo "<a href=".$liens[$i].">"."lien"."</a>";
					}
				
				}
			}
		?>
	</body>
</html>
