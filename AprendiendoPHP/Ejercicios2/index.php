<?php
    $nombre = "Isma";
    $isLogged = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Hola <?php echo $nombre ?></h1>
        <p>
            <?php
                $hour = 24;
                if ($hour > 6 && $hour < 12) {
                    echo "<p>Buenos dias</p>"; 
                } 
                if ($hour >= 12 && $hour < 20) {
                    echo "<p>Buenos tardes</p>";
                }
                if ($hour > 20 || $hour >= 1 && $hour <= 6) {
                    echo "<p>Buenos noches</p>";
                }
            ?>
        </p>
    </div>
</body>
</html>