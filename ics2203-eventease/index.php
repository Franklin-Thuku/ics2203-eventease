<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Home';
$pdo = getDBConnection();

$stmt = $pdo->query("
    SELECT e.*,
           COUNT(r.id) AS registered_count,
           (e.capacity - COUNT(r.id)) AS spots_left
    FROM events e
    LEFT JOIN registrations r ON e.id = r.event_id
    WHERE e.event_date >= CURDATE()
    GROUP BY e.id
    ORDER BY e.event_date ASC
    LIMIT 3
");
$featuredEvents = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <p class="hero-badge">Campus Event Platform</p>
        <h1>Discover events. Register in seconds.</h1>
        <p class="hero-subtitle">
            EventEase helps students browse campus workshops, seminars, sports, and social events —
            then register with real-time capacity tracking.
        </p>
        <div class="hero-actions">
            <a href="events.php" class="btn btn-primary">Browse Events</a>
            <a href="admin/create-event.php" class="btn btn-secondary">Create an Event</a>
        </div>
    </div>
    <div class="hero-stats">
        <?php
        $totalEvents = $pdo->query('SELECT COUNT(*) FROM events WHERE event_date >= CURDATE()')->fetchColumn();
        $totalRegistrations = $pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn();
        ?>
        <div class="stat-card">
            <span class="stat-number"><?= (int) $totalEvents ?></span>
            <span class="stat-label">Upcoming Events</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= (int) $totalRegistrations ?></span>
            <span class="stat-label">Registrations</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-header">
        <h2>Featured Upcoming Events</h2>
        <a href="events.php" class="link-arrow">View all events →</a>
    </div>

    <?php if (empty($featuredEvents)): ?>
        <div class="empty-state">
            <p>No upcoming events yet. Be the first to create one!</p>
            <a href="admin/create-event.php" class="btn btn-primary">Add Event</a>
        </div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($featuredEvents as $event): ?>
                <article class="event-card">
                    <span class="event-category category-<?= strtolower(htmlspecialchars($event['category'])) ?>">
                        <?= htmlspecialchars($event['category']) ?>
                    </span>
                    <h3><?= htmlspecialchars($event['title']) ?></h3>
                    <p class="event-description"><?= htmlspecialchars(substr($event['description'], 0, 120)) ?>...</p>
                    <ul class="event-meta">
                        <li>📅 <?= date('M j, Y', strtotime($event['event_date'])) ?> at <?= date('g:i A', strtotime($event['event_time'])) ?></li>
                        <li>📍 <?= htmlspecialchars($event['location']) ?></li>
                        <li>👥 <?= (int) $event['spots_left'] ?> spots left</li>
                    </ul>
                    <a href="register.php?id=<?= (int) $event['id'] ?>" class="btn btn-primary btn-block">
                        Register Now
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="section features-section">
    <h2>Why EventEase?</h2>
    <div class="features-grid">
        <div class="feature-card">
            <span class="feature-icon">🔍</span>
            <h3>Smart Search & Filters</h3>
            <p>Find events by category, date, or keyword using live JavaScript filtering.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">✅</span>
            <h3>Validated Registration</h3>
            <p>Client-side and server-side validation ensures accurate student data.</p>
        </div>
        <div class="feature-card">
            <span class="feature-icon">📱</span>
            <h3>Mobile Responsive</h3>
            <p>Register from any device with a layout that adapts to your screen size.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
