<?php
    include_once("myparam2.inc.php");
    $base="sae3";
    $idcom=mysqli_connect(MYHOST,MYUSER,MYPASS,$base)or mysqli_connect_error();
    session_start();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Noel</title>
        <link rel="stylesheet" href="styleajou.css">
    </head>
    <body>
        
        <form method="post" action="suppcadeau.php">
        <p><?php 
            $iden=$_POST['nomenfant'];
            $select="SELECT nomenfant,prenomenfant FROM Enfant WHERE Idenfant=$iden";
            $result=mysqli_query($idcom,$select);
            foreach($result as $r){
                $nom=$r['nomenfant'];
                $pre=$r['prenomenfant'];
                echo "$nom $pre";
            }?>
        </p><br>
        <P>nom du jouet a supprimer:</P>
            <select name="nomjouet">
            <?php
                
                $select="SELECT DISTINCT J.Idjouet, J.nomjouet FROM Jouet J JOIN A_une_liste A ON J.Idjouet = A.Idjouet JOIN Enfant E ON E.Idenfant = A.Idenfant WHERE E.Idenfant=$iden";
                $result=mysqli_query($idcom,$select);
                foreach($result as $r){
                    $val=$r['Idjouet'];
                    $nom=$r['nomjouet'];
                    echo "<option value='$val'>$nom</option>";
                }
                $_SESSION['nomenfant']=$iden;
                ?>
            </select>
            <br><br><button type='submit' name='supp'>supprimer le cadeau</button><br><br>
            <a href='suppcadeau.php'>retour</a>
        </form>
    </body>
</html>
