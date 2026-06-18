<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Events';
$pdo = getDBConnection();

$stmt = $pdo->query("
    SELECT e.*,
           COUNT(r.id) AS registered_count,
           (e.capacity - COUNT(r.id)) AS spots_left
    FROM events e
    LEFT JOIN registrations r ON e.id = r.event_id
    GROUP BY e.id
    ORDER BY e.event_date ASC
");
$events = $stmt->fetchAll();

$categories = ['All', 'Workshop', 'Seminar', 'Sports', 'Social', 'Career', 'Other'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <h1>Campus Events</h1>
    <p>Browse, filter, and register for upcoming campus activities.</p>
</section>

<section class="section">
    <div class="filter-bar">
        <div class="search-box">
            <label for="searchInput" class="sr-only">Search events</label>
            <input type="search" id="searchInput" placeholder="Search by title, location, or description..." autocomplete="off">
        </div>
        <div class="category-filters" id="categoryFilters">
            <?php foreach ($categories as $category): ?>
                <button type="button"
                        class="filter-btn <?= $category === 'All' ? 'active' : '' ?>"
                        data-category="<?= htmlspecialchars($category) ?>">
                    <?= htmlspecialchars($category) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <p class="results-count" id="resultsCount"><?= count($events) ?> event(s) found</p>

    <?php if (empty($events)): ?>
        <div class="empty-state">
            <p>No events available. Check back soon or create a new event.</p>
        </div>
    <?php else: ?>
        <div class="event-grid" id="eventGrid">
            <?php foreach ($events as $event): ?>
                <article class="event-card"
                         data-category="<?= htmlspecialchars($event['category']) ?>"
                         data-search="<?= htmlspecialchars(strtolower($event['title'] . ' ' . $event['description'] . ' ' . $event['location'])) ?>">
                    <span class="event-category category-<?= strtolower(htmlspecialchars($event['category'])) ?>">
                        <?= htmlspecialchars($event['category']) ?>
                    </span>
                    <h3><?= htmlspecialchars($event['title']) ?></h3>
                    <p class="event-description"><?= htmlspecialchars($event['description']) ?></p>
                    <ul class="event-meta">
                        <li>📅 <?= date('M j, Y', strtotime($event['event_date'])) ?> at <?= date('g:i A', strtotime($event['event_time'])) ?></li>
                        <li>📍 <?= htmlspecialchars($event['location']) ?></li>
                        <li>👥 <?= (int) $event['spots_left'] ?> / <?= (int) $event['capacity'] ?> spots available</li>
                    </ul>
                    <?php if ((int) $event['spots_left'] > 0): ?>
                        <a href="register.php?id=<?= (int) $event['id'] ?>" class="btn btn-primary btn-block">Register</a>
                    <?php else: ?>
                        <span class="btn btn-disabled btn-block">Fully Booked</span>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="empty-state hidden" id="noResults">
            <p>No events match your search or filter.</p>
        </div>
    <?php endif; ?>
</section>

<?php
$extraScripts = ['assets/js/events.js'];
require_once __DIR__ . '/includes/footer.php';
?>
