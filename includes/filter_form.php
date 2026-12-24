<?php
$isList = isset($tags);
?>
<form class="filter-form" method="get">
    <?php if ($isList): ?>
        <div>
            <label for="search">Search</label>
            <input type="search" id="search" name="search" value="<?= e($filter->search) ?>">
        </div>
    <?php endif; ?>
    <div>
        <label for="filter-category">Category</label>
        <select id="filter-category" name="idCategory">
            <option value="0">All</option>
            <?php printOptions($categories, $filter->idCategory); ?>
        </select>
    </div>
    <div>
        <label for="filter-priority">Priority</label>
        <select id="filter-priority" name="idPriority">
            <option value="0">All</option>
            <?php printOptions($priorities, $filter->idPriority); ?>
        </select>
    </div>
    <div>
        <label for="filter-status">Status</label>
        <select id="filter-status" name="idStatus">
            <option value="0">All</option>
            <?php printOptions($statuses, $filter->idStatus); ?>
        </select>
    </div>
    <?php if ($isList): ?>
        <div>
            <label for="filter-tag">Tag</label>
            <select id="filter-tag" name="idTag">
                <option value="0">All</option>
                <?php printOptions($tags, $filter->idTag); ?>
            </select>
        </div>
    <?php endif; ?>
    <div>
        <label for="from">Deadline from</label>
        <input type="date" id="from" name="from" value="<?= e($filter->from) ?>">
    </div>
    <div>
        <label for="to">Deadline to</label>
        <input type="date" id="to" name="to" value="<?= e($filter->to) ?>">
    </div>
    <?php if ($isList): ?>
        <div>
            <label for="sort">Sort by</label>
            <select id="sort" name="sort">
                <?php foreach (TaskFilter::SORTS as $key => $sort): ?>
                    <option value="<?= e($key) ?>"<?= $key === $filter->sort ? ' selected' : '' ?>><?= e($sort['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <div class="filter-buttons">
        <button class="confirmBtn" type="submit">Apply</button>
        <a class="confirmBtn" href="?reset=1">Reset</a>
    </div>
</form>
