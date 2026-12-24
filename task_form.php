<?php
require 'includes/init.php';

$categories = Category::all($pdo);
$priorities = Priority::all($pdo);
$statuses = Status::all($pdo);
$tags = Tag::all($pdo);
$errors = [];

if (isset($_GET['id'])) {
    $task = Task::find($pdo, (int) $_GET['id']);
    if ($task === null) {
        goToList('This task does not exist.');
    }
} else {
    $task = new Task();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    $task->name = trim((string) filter_input(INPUT_POST, 'name'));
    $task->description = trim((string) filter_input(INPUT_POST, 'description'));
    $deadline = (string) filter_input(INPUT_POST, 'deadline');
    $task->deadline = $deadline === '' ? null : $deadline;
    $task->idCategory = (int) filter_input(INPUT_POST, 'idCategory');
    $task->idPriority = (int) filter_input(INPUT_POST, 'idPriority');
    $task->idStatus = (int) filter_input(INPUT_POST, 'idStatus');

    $chosenTags = filter_input(INPUT_POST, 'tags', FILTER_VALIDATE_INT, FILTER_REQUIRE_ARRAY) ?: [];
    $task->tagIds = array_values(array_intersect(array_keys($tags), $chosenTags));

    if ($task->name === '') {
        $errors[] = 'Enter a task title.';
    } elseif (mb_strlen($task->name) > 128) {
        $errors[] = 'The title is too long (128 characters maximum).';
    }
    if (mb_strlen($task->description) > 512) {
        $errors[] = 'The description is too long (512 characters maximum).';
    }
    if ($task->deadline !== null) {
        $date = DateTime::createFromFormat('Y-m-d', $task->deadline);
        if (!$date || $date->format('Y-m-d') !== $task->deadline) {
            $errors[] = 'The deadline is not a valid date.';
        }
    }
    if (!isset($categories[$task->idCategory])) {
        $errors[] = 'Choose a category.';
    }
    if (!isset($priorities[$task->idPriority])) {
        $errors[] = 'Choose a priority.';
    }
    if (!isset($statuses[$task->idStatus])) {
        $errors[] = 'Choose a status.';
    }

    if (!$errors) {
        $isNew = $task->id === null;
        $task->save($pdo);
        goToList($isNew ? 'Task created.' : 'Task updated.');
    }
}

$title = $task->id === null ? 'To do Task Creation' : 'Task Editing';
$theme = 'theme-blue';
require 'includes/header.php';
?>

<?php if ($errors): ?>
    <div class="message message-error" role="alert">
        <p>Please correct the form:</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="task-form" method="post">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">

    <label for="name">Task Title <span class="required">*</span></label>
    <input type="text" id="name" name="name" maxlength="128" required value="<?= e($task->name) ?>">

    <label for="description">Task Description</label>
    <textarea id="description" name="description" maxlength="512" placeholder="Add details. . ."><?= e($task->description) ?></textarea>

    <label for="idCategory">Choose a category <span class="required">*</span>:</label>
    <select id="idCategory" name="idCategory" required>
        <option value="">--Choose the category--</option>
        <?php printOptions($categories, $task->idCategory); ?>
    </select>

    <label for="idPriority">Set Priority <span class="required">*</span>:</label>
    <select id="idPriority" name="idPriority" required>
        <option value="">--Choose priority Level--</option>
        <?php printOptions($priorities, $task->idPriority); ?>
    </select>

    <label for="idStatus">Set Status:</label>
    <select id="idStatus" name="idStatus">
        <?php printOptions($statuses, $task->idStatus); ?>
    </select>

    <label for="deadline">Deadline:</label>
    <input type="date" id="deadline" name="deadline" value="<?= e($task->deadline ?? '') ?>">

    <fieldset>
        <legend>Tags:</legend>
        <?php foreach ($tags as $tag): ?>
            <label class="tag">
                <input type="checkbox" name="tags[]" value="<?= $tag->id ?>"<?= in_array($tag->id, $task->tagIds, true) ? ' checked' : '' ?>>
                <?= e($tag->name) ?>
            </label>
        <?php endforeach; ?>
    </fieldset>

    <hr>
    <div class="buttons">
        <button class="Create_task" type="submit"><?= $task->id === null ? 'Create Task' : 'Save Task' ?></button>
        <a class="button_seeList" href="index.php">See task list</a>
    </div>
</form>

<?php require 'includes/footer.php'; ?>
