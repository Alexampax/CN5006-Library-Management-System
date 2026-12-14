<?php

require_once __DIR__ . "/includes/auth.php";


// Protect dashboard

requireLogin();


// Get user information

$username = htmlspecialchars(
    $_SESSION["username"],
    ENT_QUOTES,
    "UTF-8"
);

$roleId = (int) $_SESSION["role_id"];


// Define role information

if ($roleId === 1) {

    $roleName = "Μέλος";

    $menuItems = [
        [
            "title" => "Κατάλογος βιβλίων",
            "description" => "Εξερεύνησε τα διαθέσιμα βιβλία.",
            "link" => "pages/member/catalog.php"
        ],
        [
            "title" => "Οι κρατήσεις μου",
            "description" => "Δες τις κρατήσεις σου.",
            "link" => "pages/member/reservations.php"
        ],
        [
            "title" => "Οι δανεισμοί μου",
            "description" => "Παρακολούθησε τους δανεισμούς σου.",
            "link" => "pages/member/loans.php"
        ]
    ];

} elseif ($roleId === 2) {

    $roleName = "Βιβλιοθηκονόμος";

    $menuItems = [
        [
            "title" => "Διαχείριση βιβλίων",
            "description" => "Διαχείριση καταλόγου βιβλίων.",
            "link" => "pages/librarian/books.php"
        ],
        [
            "title" => "Διαχείριση κρατήσεων",
            "description" => "Προβολή και διαχείριση κρατήσεων.",
            "link" => "pages/librarian/reservations.php"
        ],
        [
            "title" => "Διαχείριση δανεισμών",
            "description" => "Παρακολούθηση δανεισμών.",
            "link" => "pages/librarian/loans.php"
        ]
    ];

} else {

    http_response_code(403);

    exit("Forbidden Action");

}

?>
<!DOCTYPE html>
<html lang="el">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Library</title>
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
>

<link
    rel="stylesheet"
    href="./assets/style.css?v=2"
>

</head>

<body class="dashboard-page">

    <!-- Navbar -->

    <nav class="navbar is-white">

        <div class="container">

            <div class="navbar-brand">

                <a class="navbar-item brand" href="index.html">
                    LIBRARY
                </a>

            </div>

            <div class="navbar-end">

                <div class="navbar-item">

                    <span class="mr-4">
                        <?= $username ?>
                    </span>

                    <a href="logout.php"
                       class="button is-danger is-light">

                        Αποσύνδεση

                    </a>

                </div>

            </div>

        </div>

    </nav>


    <!-- Dashboard -->

    <section class="section">

        <div class="container">

            <div class="mb-6">

                <h1 class="title is-2">
                    Καλώς ήρθες, <?= $username ?>!
                </h1>

                <p class="subtitle">
                    Ρόλος: <?= $roleName ?>
                </p>

            </div>


            <!-- Dashboard Menu -->

            <div class="columns is-multiline">

                <?php foreach ($menuItems as $item): ?>

                    <div class="column is-4">

                        <div class="card dashboard-card">

                            <div class="card-content">

                                <h2 class="title is-4">
                                    <?= htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8") ?>
                                </h2>

                                <p class="mb-5">
                                    <?= htmlspecialchars($item["description"], ENT_QUOTES, "UTF-8") ?>
                                </p>

                                <a
                                    href="<?= htmlspecialchars($item["link"], ENT_QUOTES, "UTF-8") ?>"
                                    class="button is-link is-fullwidth"
                                >
                                    Άνοιγμα
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

</body>

</html>