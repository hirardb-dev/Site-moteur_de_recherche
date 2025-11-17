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
        <link rel="stylesheet" href="stylea.css">
    </head>
    <body>
        <fieldset>  
            <form method="post">
                <label for="nom">nom&nbsp;:</label>
                <input type="text" id="nom" name="user_name" maxlength="16"/><br>
                <?php
                    $name=$_POST['user_name'];
                    if(!empty($_POST['user_name'])){
                        $name=mysqli_real_escape_string($idcom, trim($_POST['user_name']));
                        $select="SELECT login FROM lutin WHERE login='$name'";
                        $verif=mysqli_query($idcom,$select);
                        if(mysqli_num_rows($verif) > 0){
                            echo "Ce nom existe déjà <br>";
                        }
                        
                    }
                ?>
                <label for="commentaire">commentaire&nbsp;:</label>
                <input type="texarea" id="commmentaire" name="user_com" maxlength="200"/><br>
                <button type="submit" name="inscrit">modifier</button><br><br>
                <?php
                    if(!empty($_POST['user_name'])){
                        $nom=$_SESSION['nom'];
                        if(!(mysqli_num_rows($verif) > 0)){
                            if(!empty($_POST['user_name'])){
                                $update="UPDATE lutin SET login='$name' WHERE login='$nom'";
                                $_SESSION['nom']=$name;
                                $result=mysqli_query($idcom,$update);
                            }
                        }
                    
                    }
                    if(!empty($_POST['user_com'])){
                        $nom=$_SESSION['nom'];
                        $com=$_POST['user_com'];
                        $update="UPDATE lutin SET commentaire='$com' WHERE login='$nom'";
                        $result=mysqli_query($idcom,$update);
                    }
                    
                ?>
                <a href="profile.php">retour</a><br>
            </form>
        </fieldset>
        
    </body>
</html>
