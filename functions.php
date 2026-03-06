<?php

function loadEmployees() {
    if (!isset($_COOKIE['employees'])) {
        return [];
    }
    return json_decode($_COOKIE['employees'], true);
}

function saveEmployees($employees) {
    setcookie('employees', json_encode($employees), time() + 3600); 
}

function validateEmployee($data, $files=null) {
    $errors = [];

    if (!isset($data['matricule']) || !is_numeric($data['matricule']) || $data['matricule'] < 1000 || $data['matricule'] > 5000) {
        $errors['matricule'] = "Matricule doit être un nombre entre 1000 et 5000.";
    }

    if (empty($data['nom']) || !preg_match('/^[a-zA-Z]{3,}$/', $data['nom'])) {
        $errors['nom'] = "Nom invalide (minimum 3 lettres).";
    }

    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email invalide.";
    }

    if (empty($data['linkedin']) || !filter_var($data['linkedin'], FILTER_VALIDATE_URL)) {
        $errors['linkedin'] = "Lien LinkedIn invalide.";
    }

    if (isset($files['image']) && $files['image']['error'] == 0) {
        $ext = strtolower(pathinfo($files['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $errors['image'] = "Image invalide (jpg, jpeg, png uniquement).";
        }
    } else {
        $errors['image'] = "Image obligatoire.";
    }

    if (isset($files['cv']) && $files['cv']['error'] == 0) {
        $ext = strtolower(pathinfo($files['cv']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $errors['cv'] = "CV doit être un fichier PDF.";
        }
    } else {
        $errors['cv'] = "CV obligatoire.";
    }

    return $errors;
}

?>