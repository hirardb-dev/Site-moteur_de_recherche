<?php
if(isset($_COOKIE['fond'])&&isset($_COOKIE['texte'])){
	header('content-type: text/css');
	$fond = $_COOKIE['fond'];
	$texte = $_COOKIE['texte'];
?>
body {background-color: <?php echo $fond; ?>;}
p {color: <?php echo $texte; ?>;}
<?php } 
else{
	if(isset($_COOKIE['fond'])){?>
		body {background-color: <?php echo $_COOKIE['fond']; ?>;}
		p {color: black;}
	<?php}
	else{?>
		body {background-color: white;}
		p {color: <?php echo $_COOKIE['texte']; ?>;}
<?php		
	}
}

?>

