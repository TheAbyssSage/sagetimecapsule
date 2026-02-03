<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sage-Time Capsule</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">

    <style>
        body {
            background: #f5f5f5;
            color: #212529;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .capsule-card {
            background: #ffffff;
            border: 1px solid #dee2e6;
        }

        .capsule-title {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .capsule-date {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }

        .capsule-message-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-8">
                <div class="card capsule-card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="capsule-title h3 mb-3">Sage Time Capsule</h1>
                        <p class="text-muted mb-4">
                            A message sealed away until its future unlock date.
                        </p>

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
                            echo '<div class="alert alert-primary mb-0">';
                            echo '<strong>Locked.</strong><br>';
                            echo 'Capsule opens at:<br>';
                            echo '<span class="capsule-date">' . date('d/m/Y H:i:s', $unlockTime) . '</span>';
                            echo '</div>';
                        } else {
                            if (file_exists($messageFile)) {
                                $message = file_get_contents($messageFile);
                                echo '<h2 class="h5 mb-3">The secret message</h2>';
                                echo '<div class="capsule-message-box rounded p-3" style="white-space: pre-wrap;">';
                                echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
                                echo '</div>';
                            } else {
                                echo '<div class="alert alert-warning mb-0">';
                                echo 'The message file could not be found.';
                                echo '</div>';
                            }
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>

</html>