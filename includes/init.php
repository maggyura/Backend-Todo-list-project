<?php
session_start();

require __DIR__ . '/../db.php';
require __DIR__ . '/../classes/LookupItem.php';
require __DIR__ . '/../classes/Category.php';
require __DIR__ . '/../classes/Priority.php';
require __DIR__ . '/../classes/Status.php';
require __DIR__ . '/../classes/Tag.php';
require __DIR__ . '/../classes/Task.php';
require __DIR__ . '/../classes/TaskFilter.php';
require __DIR__ . '/../classes/Statistics.php';

if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES);
}

function printOptions(array $items, int $selectedId): void
{
    foreach ($items as $item) {
        $selected = $item->id === $selectedId ? ' selected' : '';
        echo '<option value="' . $item->id . '"' . $selected . '>' . e($item->name) . "</option>\n";
    }
}

function checkToken(): void
{
    $token = $_POST['token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        http_response_code(403);
        exit('The form has expired. Go back, reload the page and try again.');
    }
}

function goToList(string $message): never
{
    $_SESSION['message'] = $message;
    header('Location: index.php');
    exit;
}
