<?php
require 'functions.php';
$matricule = $_GET['matricule'] ?? null;
$employees = loadEmployees();

$found = null;
foreach ($employees as $e) {
    if ($e['matricule'] == $matricule) {
        $found = $e;
        break;
    }
}
if (!$found) die("Employé non trouvé");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container p-4 m-4 w-75">
<h2>Détails de <?= $found['nom'] ?></h2>
<img src="<?= $found['image'] ?>" width="150"><br>
Email : <?= $found['email'] ?><br>
LinkedIn : <a href="<?= $found['linkedin'] ?>" target="_blank"><?= $found['linkedin'] ?></a><br>
CV : <a href="<?= $found['cv'] ?>" target="_blank">Voir le CV</a><br>
</div>
</body>
</html>


