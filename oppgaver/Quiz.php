<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>PHP Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .question {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .result {
            background: #dff0d8;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<h1>Quiz - Programmering & IT</h1>

<?php
$questions = [
    [
        "question" => "Hva står HTML for?",
        "options" => ["Hyper Text Markup Language", "High Text Machine Language", "Hyperlinks Text Mark Language"],
        "answer" => 0
    ],
    [
        "question" => "Hva brukes PHP til?",
        "options" => ["Styling av nettsider", "Server-side programmering", "Databasedesign"],
        "answer" => 1
    ],
    [
        "question" => "Hvilken tag brukes for radioknapper?",
        "options" => ["radio", "input type='radio'", "button"],
        "answer" => 1
    ],
    [
        "question" => "Hva gjør CSS?",
        "options" => ["Lager databaser", "Styler nettsider", "Kjører serverkode"],
        "answer" => 1
    ],
    [
        "question" => "Hva betyr PHP?",
        "options" => ["Private Home Page", "Personal Hypertext Processor", "Hypertext Preprocessor"],
        "answer" => 2
    ],
    [
        "question" => "Hvilken løkke brukes ofte i PHP?",
        "options" => ["repeat", "for", "loop"],
        "answer" => 1
    ],
    [
        "question" => "Hva er en array?",
        "options" => ["En funksjon", "En liste med verdier", "En database"],
        "answer" => 1
    ],
    [
        "question" => "Hvilken metode sender data skjult?",
        "options" => ["GET", "POST", "SEND"],
        "answer" => 1
    ],
    [
        "question" => "Hva brukes <form> til?",
        "options" => ["Lage tabeller", "Sende data", "Lage overskrifter"],
        "answer" => 1
    ],
    [
        "question" => "Hva er riktig filendelse for PHP?",
        "options" => [".html", ".php", ".css"],
        "answer" => 1
    ]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;

    for ($i = 0; $i < count($questions); $i++) {
        if (isset($_POST["q$i"]) && $_POST["q$i"] == $questions[$i]["answer"]) {
            $score++;
        }
    }

    echo "<div class='result'>";
    echo "<h2>Resultat</h2>";
    echo "<p>Du fikk <strong>$score</strong> av <strong>" . count($questions) . "</strong> riktige svar.</p>";
    echo "</div>";
}
?>

<form method="post">
    <?php
    for ($i = 0; $i < count($questions); $i++) {
        echo "<div class='question'>";
        echo "<p><strong>Spørsmål " . ($i + 1) . ":</strong> " . $questions[$i]["question"] . "</p>";

        for ($j = 0; $j < count($questions[$i]["options"]); $j++) {
            echo "<label>";
            echo "<input type='radio' name='q$i' value='$j' required> ";
            echo $questions[$i]["options"][$j];
            echo "</label><br>";
        }

        echo "</div>";
    }
    ?>
    <button type="submit">Send inn</button>
</form>

</body>
</html>