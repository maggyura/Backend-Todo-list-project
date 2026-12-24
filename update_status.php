<?php
require 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
checkToken();

$id = (int) filter_input(INPUT_POST, 'id');
$idStatus = (int) filter_input(INPUT_POST, 'idStatus');

if (Task::find($pdo, $id) === null || !isset(Status::all($pdo)[$idStatus])) {
    goToList('The status was not changed: wrong task or status.');
}

Task::changeStatus($pdo, $id, $idStatus);
goToList('Status updated.');
