<?php
    include_once("myparam.inc.php");
    $idcom = oci_connect(MYUSER, MYPASS, MYHOST);
    if (!$idcom) {
        $e = oci_error();
        die("Erreur de connexion : " . $e['message']);
    }

    session_start();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Noël</title>
        <link rel="stylesheet" href="styleajou.css">
    </head>
    <body>
        <form method="post" action="modiftour.php">
            <p>
                <?php 
                    $iden = $_POST['nomenfant'];
                    $_SESSION['nomenfant'] = $iden;

                    $select = "SELECT NOMENFANT, PRENOMENFANT FROM ENFANT WHERE IDENFANT = :iden";
                    $stmt = oci_parse($idcom, $select);
                    oci_bind_by_name($stmt, ":iden", $iden);
                    oci_execute($stmt);

                    if ($r = oci_fetch_array($stmt, OCI_ASSOC)) {
                        $nom = $r['NOMENFANT'];
                        $pre = $r['PRENOMENFANT'];
                        echo "$nom $pre";
                    }
                    oci_free_statement($stmt);
                ?>
            </p><br>

            <label for="nom">Nom de l'enfant&nbsp;:</label>
            <input type="text" id="nom" name="user_nom"/><br>
            <label for="prenom">Prénom de l'enfant&nbsp;:</label>
            <input type="text" id="prenom" name="user_pre"/><br>
            <label for="adre">Adresse de l'enfant&nbsp;:</label>
            <input type="text" id="adre" name="user_add"/><br>
            <label for="jouet">Échange de jouet :</label><br>

            <select name="jouetenfant">
                <?php    
                    $select = "SELECT DISTINCT J.Idjouet, J.nomjouet FROM Jouet J,A_une_liste A,Enfant E WHERE J.Idjouet=A.Idjouet AND E.Idenfant=A.Idenfant AND E.IDENFANT = :iden";
                    $stmt = oci_parse($idcom, $select);
                    oci_bind_by_name($stmt, ":iden", $iden);
                    oci_execute($stmt);

                    while ($r = oci_fetch_array($stmt, OCI_ASSOC)) {
                        $val = $r['IDJOUET'];
                        $nom = $r['NOMJOUET'];
                        echo "<option value='$val'>$nom</option>";
                    }
                    oci_free_statement($stmt);
                ?>
            </select>

            <select name="nomjouet" id="jouet">
                <option value="">--jouet--</option>
                <?php    
                    $select = "SELECT NOMJOUET, IDJOUET FROM JOUET";
                    $stmt = oci_parse($idcom, $select);
                    oci_execute($stmt);

                    while ($r = oci_fetch_array($stmt, OCI_ASSOC)) {
                        $val = $r['IDJOUET'];
                        $nom = $r['NOMJOUET'];
                        echo "<option value='$val'>$nom</option>";
                    }
                    oci_free_statement($stmt);
                    oci_close($idcom);
                ?>
            </select>

            <br><br><button type='submit' name='supp'>Modifier les informations</button><br><br>
            <a href='modiftour.php'>Retour</a>
        </form>
    </body>
</html>
