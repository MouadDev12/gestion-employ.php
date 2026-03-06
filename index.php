<?php
require 'functions.php';
$employees = loadEmployees();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container p-4 m-3 w-75">
<h1>Liste des Employés</h1>
<a href="addEmp.php" class="btn btn-sm btn-primary">Ajouter un employé</a>
<div style="display:flex;flex-wrap:wrap;gap:20px;">
<?php foreach ($employees as $e): ?>
    <div style="border:1px solid #ccc; width:200px; padding:10px;">
        <img src="<?= $e['image'] ?>" width="100%">
        <h3><?= htmlspecialchars($e['nom']) ?></h3>
        <p>Email: <?= htmlspecialchars($e['email']) ?></p>
        <a href="detail.php?matricule=<?= $e['matricule'] ?>">Détails</a> |
        <a href="editEmp.php?matricule=<?= $e['matricule'] ?>">Modifier</a> |
        <a href="deleteEmp.php?matricule=<?= $e['matricule'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
    </div>
<?php endforeach; ?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>

