<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kino Pris</title>
</head>
<body>
    <li><a href="Quiz.php">Tilbake til oppgavevelger</a></li>
    <form method="post">
        <label for="barn">Antall barn mellom alderen 2-12 år:</label>
        <input type="number" name="barn" min="0"><br><br>

        <label for="ungdom">Antall ungdom mellom alderen 13-17 år:</label>
        <input type="number" name="ungdom" min="0"><br><br>

        <label for="voksne">Antall voksne over alderen 18 år:</label>
        <input type="number" name="voksne" min="0"><br><br>
        
        <input type="submit" value="Beregn pris">
    </form>
<br><br><br>
    <?php
        if (isset($_POST["barn"])) {
            $barn = $_POST["barn"];
            $ungdom = $_POST["ungdom"];
            $voksne = $_POST["voksne"];

            echo "Barn: " . ($barn * 80) . " kr\n";
            echo "Ungdom: " . ($ungdom * 100) . " kr\n";
            echo "Voksne: " . ($voksne * 120) . " kr\n";
            echo "Total pris: " . ($barn * 80 + $ungdom * 100 + $voksne * 120) . " kr\n";
           
            echo "Barn:$barn  \n";
            echo "Ungdom: $ungdom\n";
            echo "Voksne: $voksne\n";
           
        }
    ?>
</body>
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
