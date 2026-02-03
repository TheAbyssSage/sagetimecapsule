<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sage-Time</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>





    <?php

    $messageFile = 'timecapsule.txt';
    $timeFile    = 'timetounlock.txt';

    if (!file_exists($timeFile)) {

        $unlockTime = strtotime('+10 years');
        file_put_contents($timeFile, $unlockTime);
    }

    $unlockTime = (int) file_get_contents($timeFile);
    $now        = time();

    if ($now < $unlockTime) {
        echo "Capsule opens at: " . date('d/m/Y H:i:s', $unlockTime);
    } else {
        $message = file_get_contents($messageFile);
        echo "The secret message:<br><br>";
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    }

    ?>

    <!-- Bootstrap Script CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>