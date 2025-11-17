<?php
    include_once("myparam2.inc.php");
    $base="sae3";
    $idcom=mysqli_connect(MYHOST,MYUSER,MYPASS,$base)or mysqli_connect_error();
    session_start();
    if(!empty($_POST['user_login'])&&!empty($_POST['user_mdp'])){
        $nom=$_POST['user_login'];
        $_SESSION['nom']=$nom ;
    }
?>
<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Noel</title>
        <link rel="stylesheet" href="stylep.css">
    </head>
    <body>
        <form name="login" method="post">
            <label for="login">nom&nbsp;:</label>
            <input type="text" id="login" name="user_login" maxlength="16"/><br>
            <label for="mdp">mot de passe&nbsp;:</label>
            <input type="password" id="mdp" name="user_mdp" maxlength="64"/><br>
            <button type="submit" name="validation">validation</button><br>
            <?php
                if(!empty($_POST['user_login'])&&!empty($_POST['user_mdp'])){
                    $login=mysqli_real_escape_string($idcom, trim($_POST['user_login']));
                    $mdp=$_POST['user_mdp'];
                    $mdp=hash('sha256',$mdp);
                    $select="SELECT login FROM lutin WHERE login='$login' AND mdp='$mdp'";
                    $verif=mysqli_query($idcom,$select);
                    if(mysqli_num_rows($verif) > 0){
                        header("Location: page.php");
                        exit();
                    }
                    else{
                        echo "mauvais login ou mot de passe<br>";
                    }
                }
            ?>
            <a href="inscription.php">inscription</a>
            
        </form>   
    </body>
</html>
