<?php
    include_once("myparam2.inc.php");
    $base="sae3";
    $idcom=mysqli_connect(MYHOST,MYUSER,MYPASS,$base)or mysqli_connect_error();
    session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Noel</title>
        <link rel="stylesheet" href="stylep.css">
    </head>
    <body>
        <form method="post">
            <label for="nom">nom&nbsp;:</label>
            <input type="text" id="nom" name="user_name" maxlength="16"/><br>
            <?php
                $name=$_POST['user_name'];
                if(!empty($_POST['user_name'])){
                    $name=$_POST['user_name'];
                    $select="SELECT login FROM lutin WHERE login='$name'";
                    $verif=mysqli_query($idcom,$select);
                    if(mysqli_num_rows($verif) > 0){
                        echo "Ce nom existe déjà <br>";
                    }
                    
                }
            ?>
            
            <label for="mdp">mot de passe&nbsp;:</label>
            <input type="password" id="mdp" name="user_mdp" maxlength="64"/><br>
            <?php
                if(!empty($_POST['user_name'])&&!empty($_POST['user_mdp'])){
                    if(!(mysqli_num_rows($verif) > 0)){
                        $mdp=$_POST['user_mdp'];
                        $mdp=hash('sha256',$mdp);
                        $insert="INSERT INTO `lutin` VALUE ('$name','$mdp','','inconnu.png')";
                        $result=mysqli_query($idcom,$insert);
                        header("Location: projet.php");
                        exit();
                    }
                }
                else{
                    echo "veuillez renseigner vos informations";
                }
            ?>
            <br>
            <button type="submit" name="inscrit">inscrit</button><br>
        </form>
    </body>
</html>
