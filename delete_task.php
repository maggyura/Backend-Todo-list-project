<?php
require 'includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
checkToken();

Task::delete($pdo, (int) filter_input(INPUT_POST, 'id'));
goToList('Task deleted.');
