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
        <?php
            $iden=$_SESSION['nomenfant'];
            if(!empty($_POST['user_nom'])){
                $change=$_POST['user_nom'];
                $update="UPDATE Enfant SET nomenfant='$change' WHERE Idenfant=$iden";
                $result=mysqli_query($idcom,$update);

            }
            if(!empty($_POST['user_pre'])){
                $change=$_POST['user_pre'];
                $update="UPDATE Enfant SET prenomenfant='$change' WHERE Idenfant=$iden";
                $result=mysqli_query($idcom,$update);

            }
            if(!empty($_POST['user_add'])){
                $change=$_POST['user_add'];
                $update="UPDATE Enfant SET adresseenfant='$change' WHERE Idenfant=$iden";
                $result=mysqli_query($idcom,$update);

            }
            if(!empty($_POST['nomjouet'])){
                $change=$_POST['nomjouet'];
                $idjouet=$_POST['jouetenfant'];
                $update="UPDATE A_une_liste SET Idjouet=$change WHERE Idjouet=$idjouet AND Idenfant=$iden";
                $result=mysqli_query($idcom,$update);

            }
        ?>
        <form method="post" action="modiftour_1.php">
        <P>nom de l'Enfant:</P>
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
            <br><button type='submit' name='nom'>modifier les info sur cette enfant</button><br><br>
            
            <br><a href='infotournée.php'>retour</a>
            
        </form>
    </body>
</html>
