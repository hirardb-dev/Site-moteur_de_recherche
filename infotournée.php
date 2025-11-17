<?php
    include_once("myparam2.inc.php");
    $base="sae3";
    $idcom=mysqli_connect(MYHOST,MYUSER,MYPASS,$base)or mysqli_connect_error();
    session_start();
    $_SESSION['info_tour']=null;
    $_SESSION['nomenfant']=null;
    $_SESSION['nomjouet']=null;
?>
<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Noel</title>
        <link rel="stylesheet" href="styleinfo.css">
    </head>
    <body>
        <form method="post">
            <P>numero de la tournée</P>
            <input type="text" name="info_tour"/>
        </form>
        <?php
            if(!empty($_POST['info_tour'])&&isset($_POST['info_tour'])){
                $j=1;
                $inter=$_POST['info_tour'];
                $select="SELECT DISTINCT Enfant.nomenfant,Enfant.prenomenfant,Enfant.adresseenfant,GROUP_CONCAT(DISTINCT Elfe.nomelfe SEPARATOR ', ') AS nomelfe,GROUP_CONCAT(DISTINCT Jouet.nomjouet SEPARATOR ', ') AS nomjouet,GROUP_CONCAT(DISTINCT Intermittent.nominter SEPARATOR ', ') AS nominter,Tournee.Idtraineau FROM Tournee,Enfant,Jouet,Elfe,Intermittent,A_une_liste WHERE Tournee.Idtournee=Enfant.Idtournee AND Elfe.Idtraineau=Tournee.Idtraineau AND Tournee.Idtournee=Intermittent.Idtournee AND Jouet.Idjouet=A_une_liste.Idjouet AND A_une_liste.Idenfant=Enfant.Idenfant AND A_une_liste.Idjouet=Jouet.Idjouet AND Tournee.Idtournee='$inter' GROUP BY Enfant.Idenfant";
                $result=mysqli_query($idcom,$select);?>
                <br><table>
                    <thead>
                        <tr>
                            <th scope="col">n°</th>
                            <th scope="col">nom enfant</th>
                            <th scope="col">prenom enfant</th>
                            <th scope="col">adresse de l'enfant</th>
                            <th scope="col">nom du jouet</th>
                            <th scope="col">id du traineau</th>
                            <th scope="col">nom de l'Elfe</th>
                            <th scope="col">nom de l'intermittent</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result  as  $i){
                            $nen=$i['nomenfant'];
                            $pen=$i['prenomenfant'];
                            $aen=$i['adresseenfant'];
                            $itr=$i['Idtraineau'];
                            $nel=$i['nomelfe'];
                            $njo=$i['nomjouet'];
                            $nin=$i['nominter'];
                            echo "<tr>
                                <td>$j</td>
                                <td>$nen</td>
                                <td>$pen</td>
                                <td>$aen</td>
                                <td>$njo</td>
                                <td>$itr</td>
                                <td>$nel</td>
                                <td>$nin</td>
                            </tr>";
                            $j=$j+1;
                        }
            }
            ?>
            </tbody>
        </table><br>
        <a href="modiftour.php">Modifier une tournée</a>
        <a href="ajoutetour.php">Ajoute un cadeau</a>
        <a href="suppcadeau.php">Supprimer un cadeau</a><br><br>
        <a href="tournées.php">retour</a>
    </body>
</html>
