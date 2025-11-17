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
        <link rel="stylesheet" href="stylet2.css">
    </head>
    <body>
        <?php
            $select='SELECT DISTINCT Tournee.Idtournee,COUNT(DISTINCT Enfant.Idenfant) AS nb_enfants,COUNT(DISTINCT Jouet.Idjouet) AS nb_jouets FROM Tournee,Jouet,Enfant,A_une_liste WHERE Tournee.Idtournee=Jouet.Idtournee AND Enfant.Idtournee=Tournee.Idtournee AND A_une_liste.Idjouet=Jouet.Idjouet AND A_une_liste.Idenfant=Enfant.Idenfant GROUP BY Tournee.Idtournee ORDER BY Tournee.Idtournee';
            //$select="SELECT login FROM lutin WHERE login='4'";
            $result=mysqli_query($idcom,$select);
            if($result){?>

                <table>
                    <thead>
                        <tr>
                            <th scope="col">Idtournée</th>
                            <th scope="col">nombre de jouet dans la tournée</th>
                            <th scope="col">nombre d'enfants dans la tournée</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result  as  $i){
                            $idto=$i['Idtournee'];
                            $njo=$i['nb_jouets'];
                            $nen=$i['nb_enfants'];
                            echo "<tr>
                                <td>$idto</td>
                                <td>$njo</td>
                                <td>$nen</td>
                            </tr>";
                        }
            }
            ?>
            </tbody>
            <tfoot>
                <td colspan="3">
                    <a href="infotournée.php">En savoir plus sur les tournées</a>
                </td>
            </tfoot>
        </table>
        <a class="lien" href="page.php">Retour</a>
    </body>
</html>
