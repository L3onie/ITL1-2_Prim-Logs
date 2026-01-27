<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Primzahlen & Logarithmus</title>
</head>

<body>
    <h1>Primzahlenberechnung</h1>

    <!-- Form zur Dateneingabe für die Primzahlen -->
    <form method="post">
        <label for="prim_number">Gib eine Zahl ein:</label>
        <input type="number" name="prim_number" id="prim_number" min="2" required>
        <input type="submit" value="Primzahlen berechnen">
    </form>

    <?php
    // Funktion zum prüfen ob es eine prim Zahl ist
    function isPrim($number)
    {
        if ($number < 2)
            return false;
        for ($i = 2; $i <= $number / 2; $i++) { // Prüfen bis zur Hälfte der Zahl
            if ($number % $i == 0)
                return false; // Nicht prim
        }
        return true;
    }

    if (isset($_POST['prim_number'])) { // Prüfen ob das Formular abgeschickt wurde
        $n = (int) $_POST['prim_number']; // Eingabezahl holen und zu Int umwandeln
        echo "<h2>Primzahlen von 1 bis $n:</h2>";

        $prim_numbers = []; // Array zum Speichern der Primzahlen
        for ($i = 2; $i <= $n; $i++) { // Schleife von 2 bis n
            if (isPrim($i))
                $prim_numbers[] = $i;
        }

        echo implode(", ", $prim_numbers); // Primzahlen als kommagetrennte Liste ausgeben
    }
    ?>

    <h1>Logarithmische Funktion</h1>

    <!-- Form zur Dateneingabe für Log anzeigen/zeichnen -->
    <form method="post">
        <label for="log_number">Gib eine Zahl ein:</label>
        <input type="number" name="log_number" id="log_number" min="1" required>
        <input type="submit" value="Logarithmus berechnen">
    </form>

    <?php
    if (isset($_POST['log_number'])) { // Prüfen ob das Formular abgeschickt wurde
        $max = (int) $_POST['log_number']; // Eingabezahl holen und zu Int umwandeln
        echo "<h2>Natürlicher Logarithmus von 1 bis $max:</h2>";
        echo "<pre>";
        for ($i = 1; $i <= $max; $i++) { // Schleife von 1 bis max
            $logValue = log($i); // Natürlicher Logarithmus berechnen
            $numStars = round($logValue * 5); // Skalieren für Anzeige
            echo $i . " | " . str_repeat("*", $numStars) . "<br>"; // Ausgabe mit Sternchen
        }
        echo "</pre>";
    }
    ?>

</body>

</html>