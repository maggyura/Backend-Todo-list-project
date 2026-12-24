<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Pixelify+Sans&amp;family=Press+Start+2P&amp;display=swap">
    <link rel="stylesheet" href="css/style.css?v=3">
</head>
<body class="<?= e($theme) ?>">
<header>
    <?php if ($theme === 'theme-purple'): ?>
        <img id="ribbon" src="images/ribbon.gif" alt="">
    <?php endif; ?>
    <h1><?= e($title) ?></h1>
    <?php if ($theme === 'theme-purple'): ?>
        <nav aria-label="Main menu">
            <a class="add_task" href="index.php">Task list</a>
            <a class="add_task" href="task_form.php">Add Tasks+</a>
            <a class="add_task" href="statistics.php">Statistics</a>
        </nav>
    <?php endif; ?>
</header>
<main>
