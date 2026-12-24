<?php
require 'includes/init.php';

if (isset($_GET['reset'])) {
    unset($_SESSION['filters']);
} elseif ($_GET) {
    $_SESSION['filters'] = $_GET;
}
$filter = TaskFilter::fromArray($_SESSION['filters'] ?? []);

$tasks = Task::search($pdo, $filter);
$categories = Category::all($pdo);
$priorities = Priority::all($pdo);
$tags = Tag::all($pdo);
$statuses = Status::all($pdo);
$counts = Status::countTasks($pdo);

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$groups = ['Active Tasks' => [], 'Completed Tasks' => []];
foreach ($tasks as $task) {
    $groupName = $task->idStatus === Status::COMPLETED ? 'Completed Tasks' : 'Active Tasks';
    $groups[$groupName][] = $task;
}

$title = 'Current Tasks';
$theme = 'theme-purple';
require 'includes/header.php';
?>

<?php if ($message !== ''): ?>
    <p class="message" role="status"><?= e($message) ?></p>
<?php endif; ?>

<ul class="counters" aria-label="Number of tasks per status">
    <?php foreach ($counts as $count): ?>
        <li><strong><?= (int) $count['total'] ?></strong> <?= e($count['name']) ?></li>
    <?php endforeach; ?>
</ul>

<?php require 'includes/filter_form.php'; ?>

<?php foreach ($groups as $groupName => $groupTasks): ?>
    <section>
        <h2><?= e($groupName) ?></h2>

        <?php if (!$groupTasks): ?>
            <p>No tasks here.</p>
        <?php endif; ?>

        <div class="task_container">
            <?php foreach ($groupTasks as $task): ?>
                <article class="task">
                    <h3><b>Name:</b> <?= e($task->name) ?></h3>
                    <hr>
                    <p><b>Description:</b> <?= $task->description === '' ? 'No description' : nl2br(e($task->description)) ?></p>
                    <hr>
                    <p><b>Category:</b> <?= e($task->categoryName) ?></p>
                    <hr>
                    <p><b>Priority:</b> <?= e($task->priorityName) ?></p>
                    <hr>
                    <p>
                        <b>Deadline:</b>
                        <?= $task->deadline === null ? 'None' : date('d/m/Y', strtotime($task->deadline)) ?>
                        <?php if ($task->isOverdue()): ?>
                            <strong class="overdue">Overdue</strong>
                        <?php endif; ?>
                    </p>
                    <hr>
                    <p><b>Tags:</b> <?= $task->tagNames === '' ? 'None' : e($task->tagNames) ?></p>
                    <hr>

                    <form action="update_status.php" method="post" class="status-form">
                        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                        <input type="hidden" name="id" value="<?= $task->id ?>">
                        <label for="status-<?= $task->id ?>">Change Status:</label>
                        <select id="status-<?= $task->id ?>" name="idStatus">
                            <?php printOptions($statuses, $task->idStatus); ?>
                        </select>
                        <button class="confirmBtn" type="submit">Confirm</button>
                    </form>

                    <div class="task-actions">
                        <a class="confirmBtn" href="task_form.php?id=<?= $task->id ?>" aria-label="Edit <?= e($task->name) ?>">Edit</a>
                        <form action="delete_task.php" method="post" onsubmit="return confirm('Delete this task?')">
                            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                            <input type="hidden" name="id" value="<?= $task->id ?>">
                            <button class="confirmBtn" type="submit" aria-label="Delete <?= e($task->name) ?>">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<?php require 'includes/footer.php'; ?>
