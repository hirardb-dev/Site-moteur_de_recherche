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
            <img
            src=<?php
                $select=$_SESSION['nom'];
                $image=mysqli_query($idcom,"SELECT * FROM lutin WHERE login='$select'");
                foreach ($image  as  $i){$img=$i['pp'];echo "'$img'";}
            ?>
            alt="The head and torso of a dinosaur skeleton;
                    it has a large head with long sharp teeth"
            width="100"
            height="100"/><br><br>
            <p><?php echo $_SESSION['nom']?></p><br>
            <p><?php foreach ($image  as  $i){$img=$i['commentaire'];echo "$img";}?></p><br>
            <p><a href="modifiprofile.php">modifier le profile</a></p><br><br>
            <p><a href="page.php">retour</a></p>
        </fieldset>
        
    </body>
</html>
