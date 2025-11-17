<?php
session_start();
if(isset($_SESSION['fond'])&&isset($_SESSION['fond'])){
	header('content-type: text/css');
	$fond = $_SESSION['fond'];
	$texte = $_SESSION['texte'];
?>
body {background-color: <?php echo $fond; ?>;}
p {color: <?php echo $texte; ?>;}
<?php } 
else{
	if(isset($_SESSION['fond'])){?>
		body {background-color: <?php echo $_SESSION['fond']; ?>;}
		p {color: black;}
	<?php}
	else{?>
		body {background-color: white;}
		p {color: <?php echo $_SESSION['texte']; ?>;}
<?php		
	}
}

?>

