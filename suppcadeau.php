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
        <form method="post" action="suppcadeau_1.php">
        <P>nom de l'enfant:</P>
            <select name="nomenfant">
            <?php
                $select="SELECT DISTINCT Enfant.Idenfant,Enfant.nomenfant,Enfant.prenomenfant FROM Enfant,A_une_liste WHERE Enfant.Idenfant=A_une_liste.Idenfant";
                $result=mysqli_query($idcom,$select);
                foreach($result as $r){
                    $val=$r['Idenfant'];
                    $nom=$r['nomenfant'];
                    $pre=$r['prenomenfant'];
                    echo "<option value='$val'>$nom $pre</option>";
                }
                ?>
            </select>
            <br><button type='submit' name='ajouter'>choisir le jouet</button><br><br>
            <?php
                if(!empty($_POST['nomjouet'])){
                    $nomenfant=$_SESSION['nomenfant'];
                    $nomjouet=$_POST['nomjouet'];
                    $delete="DELETE FROM A_une_liste WHERE Idenfant=$nomenfant AND Idjouet=$nomjouet";
                    $result=mysqli_query($idcom,$delete);
                    echo "cadeau supprimer<br>";
                }    
            ?>
            <br><a href='infotournée.php'>retour</a>
            
        </form>
    </body>
</html>
