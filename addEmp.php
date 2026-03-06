<?php
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateEmployee($_POST, $_FILES);

    if (empty($errors)) {
        $employees = loadEmployees();

        $imagePath = 'uploads/images/' . uniqid() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

        $cvPath = 'uploads/cvs/' . uniqid() . '_' . $_FILES['cv']['name'];
        move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);

        $employee = [
            'matricule' => $_POST['matricule'],
            'nom'       => $_POST['nom'],
            'email'     => $_POST['email'],
            'linkedin'  => $_POST['linkedin'],
            'image'     => $imagePath,
            'cv'        => $cvPath
        ];

        $employees[] = $employee;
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
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container p-4 m-4 w-75">
<form method="POST" enctype="multipart/form-data">
    <input class="form-control" name="matricule" placeholder="Matricule" type="number"><br>
    <input class="form-control" name="nom" placeholder="Nom"><br>
    <input class="form-control" name="email" placeholder="Email"><br>
    <input class="form-control" name="linkedin" placeholder="Profil LinkedIn"><br>
    <input class="form-control" type="file" name="image"><br>
    <input class="form-control" type="file" name="cv"><br>
    <button type="submit" class="btn btn-sm btn-primary">Ajouter</button>
</form>
</div>
<?php if (!empty($errors)) foreach ($errors as $err) echo "<p style='color:red'>$err</p>"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>


