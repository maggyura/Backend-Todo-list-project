<?php
require 'includes/init.php';

$filter = TaskFilter::fromArray($_GET);
$categories = Category::all($pdo);
$priorities = Priority::all($pdo);
$statuses = Status::all($pdo);

$statistics = new Statistics($pdo, $filter);
$totals = $statistics->totals();
$charts = [
    'Tasks by status' => $statistics->byStatus(),
    'Tasks by priority' => $statistics->byPriority(),
    'Tasks by category' => $statistics->byCategory(),
    'Completed by month' => $statistics->completedByMonth(),
];
$taskLists = [
    'Overdue tasks' => $statistics->overdueTasks(),
    'Upcoming tasks (next 7 days)' => $statistics->upcomingTasks(),
];

function numberOrDash(?string $number, string $unit): string
{
    return $number === null ? '-' : e($number . $unit);
}

$title = 'Statistics';
$theme = 'theme-purple';
require 'includes/header.php';
?>

<section aria-labelledby="filter-title">
    <h2 id="filter-title">Filter</h2>
    <?php require 'includes/filter_form.php'; ?>
</section>

<section aria-labelledby="numbers-title">
    <h2 id="numbers-title">Productivity</h2>
    <ul class="counters">
        <li><strong><?= (int) $totals['total'] ?></strong> Tasks</li>
        <li><strong><?= (int) $totals['completed'] ?></strong> Completed</li>
        <li><strong><?= (int) $totals['overdue'] ?></strong> Overdue</li>
        <li><strong><?= numberOrDash($totals['completionRate'], '%') ?></strong> Completion rate</li>
        <li><strong><?= numberOrDash($totals['onTimeRate'], '%') ?></strong> Finished on time</li>
        <li><strong><?= numberOrDash($totals['averageDays'], '') ?></strong> Average days to finish</li>
    </ul>
    <label for="completion">Task completion progress</label>
    <progress id="completion" max="100" value="<?= (int) $totals['completionRate'] ?>"></progress>
</section>

<section aria-labelledby="charts-title">
    <h2 id="charts-title">Charts</h2>
    <div class="chart-grid">
        <?php foreach ($charts as $chartTitle => $rows): ?>
            <article class="panel">
                <h3><?= e($chartTitle) ?></h3>
                <?php if (!$rows): ?>
                    <p>Nothing to show yet.</p>
                <?php else: ?>
                    <ul class="chart">
                        <?php foreach ($rows as $row): ?>
                            <li>
                                <span><?= e($row['name']) ?></span>
                                <span class="bar" data-total="<?= (int) $row['total'] ?>"></span>
                                <strong><?= (int) $row['total'] ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section aria-labelledby="deadlines-title">
    <h2 id="deadlines-title">Deadlines</h2>
    <div class="chart-grid">
        <?php foreach ($taskLists as $listTitle => $rows): ?>
            <article class="panel">
                <h3><?= e($listTitle) ?></h3>
                <?php if (!$rows): ?>
                    <p>No tasks.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($rows as $row): ?>
                            <li>
                                <a href="task_form.php?id=<?= (int) $row['idTask'] ?>"><?= e($row['Task']) ?></a>,
                                <?= date('d/m/Y', strtotime($row['Deadline'])) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<script src="js/charts.js?v=3"></script>

<?php require 'includes/footer.php'; ?>
