<?php
require 'functions.php';

$matricule = $_GET['matricule'] ?? null;
$employees = loadEmployees();

$employees = array_filter($employees, fn($e) => $e['matricule'] != $matricule);
saveEmployees(array_values($employees)); // réindexe le tableau
header("Location: index.php");
exit();

?>