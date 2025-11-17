<html>
	<h2 align=center>Bizarre...</h2>
	<body>
		<form method="post" action="bizarre.php">
		<input type="text" name="arg" />
		<input type="submit" value="Envoyer" />
		</form><br>
		<?php 
			if(isset($_POST['arg'])){
				bizarre($_POST['arg']);
			}
			function bizarre($arg1){
				$mot=explode(" ",$arg1);
				//echo $mot[1];
				$j=0;
				for($i=0;$i<count($mot);$i++){
					if(preg_match("/^[0-9]+$/",$mot[$i])){
						$motint[$j]=$mot[$i];
						$j=$j+1;
					}
				}
				//echo $motint[1];
				$resultat="";
				for($i=0;$i<count($motint);$i++){
					$m=$motint[$i]*2;
					$resultat.=$m.".".$m." ";
				}
				echo $resultat;
			}
		?>
	</body>
</html>
