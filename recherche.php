<html>
<head>
    <title>Recherche tournée</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #4caf50;
        }
        .container {
            text-align: center;
            background: red;
            padding: 50px;
            border-radius: 100px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 20);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Rechercher</h2>
        <form method="post" action="resultat.php">
            <input type="text" name="recherche" />
            <input type="submit" value="Envoyer" />
        </form>
    </div>
</body>
</html>
