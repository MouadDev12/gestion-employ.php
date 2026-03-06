<?php
require 'functions.php';

$matricule = $_GET['matricule'] ?? null;
$employees = loadEmployees();

// chercher l'employé à modifier
$index = null;
foreach ($employees as $i => $e) {
    if ($e['matricule'] == $matricule) {
        $index = $i;
        break;
    }
}

if ($index === null) {
    die("Employé introuvable !");
}

$employee = $employees[$index];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    // On vérifie les champs modifiables
    if (empty($_POST['nom']) || !preg_match('/^[a-zA-Z]{3,}$/', $_POST['nom'])) {
        $errors['nom'] = "Nom invalide (minimum 3 lettres).";
    }

    if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email invalide.";
    }

    if (empty($_POST['linkedin']) || !filter_var($_POST['linkedin'], FILTER_VALIDATE_URL)) {
        $errors['linkedin'] = "Lien LinkedIn invalide.";
    }

    // Image (facultative en update)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $errors['image'] = "Image invalide.";
        } else {
            $imagePath = 'uploads/images/' . uniqid() . '_' . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
            $employee['image'] = $imagePath;
        }
    }

    // CV (facultatif aussi)
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $errors['cv'] = "CV invalide (PDF uniquement).";
        } else {
            $cvPath = 'uploads/cvs/' . uniqid() . '_' . $_FILES['cv']['name'];
            move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);
            $employee['cv'] = $cvPath;
        }
    }

    if (empty($errors)) {
        // mettre à jour les données
        $employee['nom'] = $_POST['nom'];
        $employee['email'] = $_POST['email'];
        $employee['linkedin'] = $_POST['linkedin'];

        $employees[$index] = $employee;
        saveEmployees($employees);
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
<div class="container p-4 m-3 w-75">
<h2>Modifier l'employé : <?= htmlspecialchars($employee['nom']) ?></h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($employee['nom']) ?>" placeholder="Nom"><br>
    <input type="text" class="form-control" name="email" value="<?= htmlspecialchars($employee['email']) ?>" placeholder="Email"><br>
    <input type="text" class="form-control" name="linkedin" value="<?= htmlspecialchars($employee['linkedin']) ?>" placeholder="LinkedIn"><br>

    Image actuelle : <img src="<?= $employee['image'] ?>" width="100"><br>
    <input type="file" class="form-control" name="image"><br>

    CV actuel : <a href="<?= $employee['cv'] ?>" target="_blank">Voir le CV</a><br>
    <input type="file" class="form-control" name="cv"><br>

    <button type="submit" class="btn btn-sm btn-primary">Enregistrer les modifications</button>
</form>

  <?php if (!empty($errors)) foreach ($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>


