<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <title>Primzahlen & Log</title>
</head>
<!DOCTYPE html>
<html lang="de">
<body>
    <h1>Primzahlen:</h1>

    <form method="post">
        <label for="number">Gib eine number ein:</label>
        <input type="number" name="number" id="number" min="2" required>
        <input type="submit" value="Berechnen">
    </form>

    <?php
    if (isset($_POST['number'])) {
        $n = (int) $_POST['number'];
        echo "<h2>Primzahlen von 1 bis $n:</h2>";

        function isPrim($number)
        {
            if ($number < 2)
                return false;
            for ($i = 2; $i <= $number / 2; $i++) {
                if ($number % $i == 0) {
                    return false;
                }
            }
            return true;
        }

        $prim_numbers = [];
        for ($i = 2; $i <= $n; $i++) {
            if (isPrim($i)) {
                $prim_numbers[] = $i;
            }
        }

        echo implode(", ", $prim_numbers);
    }
    ?>

</body>
</html>