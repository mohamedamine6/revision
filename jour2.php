<?php
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';

if (isset($_POST['name']) && isset($_POST['age'])) {
    $message = "Bienvenue " . htmlspecialchars($name) . "\n";
    $message .= "Vous avez " . $age . " ans.\n";

    if ($age < 18) {
        $message .= "Vous êtes mineur.";
    } elseif ($age >= 60) {
        $message .= "Vous êtes senior.";
    } else {
        $message .= "Vous êtes majeur.";
    }

    echo "<script>alert(" . json_encode($message) . ");</script>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jour 2</title>
    <link rel="stylesheet" href="cssJour2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="card cards">
            <div class="card-body">
                <form action="jour2.php" method="POST">

                    <div class="mb-3 mt-3">
                        <label for="nom">Nom :</label>
                        <input type="text" id="name" name="name" placeholder="Entrez votre nom" required>
                    </div>

                    <div class="mb-3">
                        <label for="nom">Age :</label>
                        <input type="number" id="age" name="age" placeholder="Entrez votre âge" min="0" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Valider</button>
                </form>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </div>
</body>

</html>