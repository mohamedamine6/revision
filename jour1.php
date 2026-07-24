<?php 
$nom = "Mohamed Amine HACHCHAM";
$formation = "Développeur Web";
$langage = "PHP";
$age = 32;
$date = date("d/m/Y");
$annee = 2026;
$ville = "Rabat";

//echo "En $annee $nom apprend $langues et Mysql";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jour 1</title>
    <link rel="stylesheet" href="cssJour1.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Bienvenue <span class="name"><?php echo $nom; ?></span></h1>
        <ul class="list-group lists mt-4">
            <li class="list-group-item">Formation : <?php echo $formation ; ?></li>
            <li class="list-group-item">Langage préféré : <?php echo $langage ; ?></li>
            <li class="list-group-item">Age : <?php echo $age ; ?> ans</li>
            <li class="list-group-item">Date : <?php echo $date ; ?></li>
            <li class="list-group-item">Ville : <?php echo $ville ; ?></li>
        </ul>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </div>
</body>
</html>
