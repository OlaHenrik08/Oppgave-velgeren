<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Hvem Er Eldst</title>
</head>
<body>
    <li><a href="Quiz.php">Tilbake til oppgavevelger</a></li>
    <h1>Hvem Er Eldst?</h1>
    <h2>Skriv inn navn og alder for to buddies og se hvem som er eldst.</h2>
    <form method="POST">
        <h3>Person nr1</h3>
        <label for="navn1">Navn:</label>
        <input type="text" name="navn1" required><br>
        <label for="alder1">Alder:</label>
        <input type="number" name="alder1" required><br><br>

        <h3>Person nr2</h3>
        <label for="navn2">Navn:</label>
        <input type="text" name="navn2" required><br>
        <label for="alder2">Alder:</label>
        <input type="number" name="alder2" required><br><br>

        <button type="submit">Sammenlign</button>
    </form>
    <br><br><br>
    <?php
    if (isset($_POST['navn1']) && isset($_POST['alder1']) && isset($_POST['navn2']) && isset($_POST['alder2'])) {
        $navn1 = $_POST['navn1'];
        $alder1 = $_POST['alder1'];
        $navn2 = $_POST['navn2'];
        $alder2 = $_POST['alder2'];
        
        if ($alder1 > $alder2) {
            $differanse = $alder1 - $alder2;
            echo "<h2 class='result'>$navn1 på $alder1 år er eldst</h2>";
            echo "<p class='result'>Aldersdifferansen er: $differanse år</p>";
        } elseif ($alder2 > $alder1) {
            $differanse = $alder2 - $alder1;
            echo "<h2 class='result'>$navn2 på $alder2 år er eldst</h2>";
            echo "<p class='result'>Aldersdifferansen er: $differanse år</p>";
        } else {
            echo "<h2 class='result'>$navn1 og $navn2 er like gamle ($alder1 år)</h2>";
        }
    }
    ?>
</body>
<!-- hadde litt tid hjemme så la på litt css for gøy ;) -->
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background-color: #E3F2FD;
            font-size: 24px;
        }
        form {
            background-color: #FFFFFF;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #1976D2;
            font-size: 64px;
            margin-bottom: 10px;
        }
        h2 {
            color: #424242;
            font-size: 28px;
        }
        h3 {
            font-size: 32px;
            color: #1565C0;
        }
        input {
            padding: 16px;
            margin: 10px 0;
            font-size: 22px;
            width: 400px;
            border: 2px solid #90CAF9;
            border-radius: 8px;
        }
        input:focus {
            outline: none;
            border-color: #1976D2;
        }
        button {
            padding: 20px 40px;
            background-color: #2196F3;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 20px;
            box-shadow: 0 5px 8px rgba(0, 0, 0, 0.2);
            font-size: 24px;
            border-radius: 8px;
            font-weight: bold;
        }
        button:hover {
            background-color: #1976D2;
        }
        .result {
            color: #FFFFFF;
            font-weight: bold;
            margin-top: 30px;
            background-color: #1976D2;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            font-size: 26px;
        }
    </style>
</html>