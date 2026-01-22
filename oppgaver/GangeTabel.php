<?php
$tall = isset($_POST['tall']) ? intval($_POST['tall']) : null;
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="utf-8">
    <title>Gangetabell</title>
</head>
<body>
    <li><a href="Quiz.php">Tilbake til oppgavevelger</a></li>
    <form method="post" action="">
        Oppgi et tall (1-10):
        <input type="number" name="tall" min="1" max="10" required value="<?php echo htmlspecialchars($tall ?? ''); ?>">
        <input type="submit" value="Vis">
    </form>

    <?php if ($tall !== null): ?>
        <?php if ($tall < 1 || $tall > 10): ?>
            <p>Velg et tall mellom 1 og 10.</p>
        <?php else: ?>
            <p>Her ser du <?php echo $tall; ?> gangen:
            <?php
                for ($i = 1; $i <= 10; $i++) {
                    echo $tall * $i;
                    if ($i < 10) echo ' ';
                }
            ?>
            </p>
        <?php endif; ?>
    <?php endif; ?>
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
