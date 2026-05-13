<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Weisheit des Tages</title>
<style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; background: #f4f4f4; }
        header { text-align: center; margin-bottom: 30px; }
        #bbc-logo { max-width: 200px; height: auto; }
        .random-quote { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 20px 0; font-style: italic; font-size: 1.2em; }
        form { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input[type="text"] { width: 70%; padding: 10px; margin-right: 10px; }
        input[type="submit"] { padding: 10px 20px; background: #bb1919; color: white; border: none; border-radius: 5px; cursor: pointer; }
        input[type="submit"]:hover { background: #990000; }
</style>
</head>
<body>
<header>
<img id="bbc-logo" src="https://cdn.prod.website-files.com/689df7588071e875bdf7d920/689e0a1aac2b43046a6232c8_Bbc-Logo-Schwarz-p-500.png">
<h1>Weisheit des Tages</h1>
</header>
 
    <div class="random-quote">
<?php
        // DB-Verbindung (passe an: RDS-Endpoint, User, Pass, DB-Name)
        $host = 'your-rds-endpoint.region.rds.amazonaws.com'; // Aus CF-Outputs
        $db = 'wisdomdb';
        $user = 'admin';
        $pass = 'yourpassword';
 
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 
        // Zufällige Weisheit
        $stmt = $pdo->query("SELECT text FROM wisdom ORDER BY RAND() LIMIT 1");
        $quote = $stmt->fetchColumn();
        if ($quote) {
            echo htmlspecialchars($quote);
        } else {
            echo "Keine Weisheiten vorhanden. Füge welche hinzu!";
        }
        ?>
</div>
 
    <form method="POST">
<label for="weisheit">Neue Weisheit eingeben:</label><br>
<input type="text" id="weisheit" name="weisheit" maxlength="500" required placeholder="Deine Weisheit hier...">
<input type="submit" value="Speichern">
</form>
 
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['weisheit'])) {
        $newQuote = trim($_POST['weisheit']);
        if (strlen($newQuote) > 0 && strlen($newQuote) <= 500) {
            $stmt = $pdo->prepare("INSERT INTO wisdom (text) VALUES (?)");
            $stmt->execute([$newQuote]);
            echo "<p style='color: green; background: white; padding: 10px; border-radius: 5px;'>Weisheit gespeichert! Lade neu für Zufallsanzeige.</p>";
        }
    }
    ?>
</body>
</html>
