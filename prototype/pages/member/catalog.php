<?php

require_once __DIR__ . "/../../includes/auth.php";

requireRole([1]);

?>

<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Κατάλογος Βιβλίων | Library</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
    >

    <link
        rel="stylesheet"
        href="../../assets/style.css?v=2"
    >

</head>

<body class="dashboard-page">

    <nav class="navbar is-white">

        <div class="container">

            <a href="../../dashboard.php" class="navbar-item brand">
                LIBRARY
            </a>

            <div class="navbar-end">

                <a href="../../dashboard.php"
                   class="navbar-item">
                    Dashboard
                </a>

            </div>

        </div>

    </nav>

    <section class="section">

        <div class="container">

            <p class="section-label">MEMBER AREA</p>

            <h1 class="title is-2">
                Κατάλογος Βιβλίων
            </h1>

            <p class="subtitle">
                Εξερεύνησε τη συλλογή της βιβλιοθήκης μας.
            </p>

            <div class="card dashboard-card">

                <div class="card-content">

                    <h2 class="title is-4">
                        Διαθέσιμα βιβλία
                    </h2>

                    <p>
                        Η λειτουργία καταλόγου βιβλίων
                        θα υλοποιηθεί στο Μέρος Β.
                    </p>

                </div>

            </div>

        </div>

    </section>

</body>

</html>