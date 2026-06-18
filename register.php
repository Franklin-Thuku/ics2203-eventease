<?php
require_once __DIR__ . '/config/database.php';

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$eventId) {
    header('Location: events.php');
    exit;
}

$pdo = getDBConnection();
$stmt = $pdo->prepare("
    SELECT e.*,
           COUNT(r.id) AS registered_count,
           (e.capacity - COUNT(r.id)) AS spots_left
    FROM events e
    LEFT JOIN registrations r ON e.id = r.event_id
    WHERE e.id = ?
    GROUP BY e.id
");
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: events.php');
    exit;
}

$pageTitle = 'Register - ' . $event['title'];
$isFull = (int) $event['spots_left'] <= 0;

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <h1>Event Registration</h1>
    <p>Complete the form below to register for this event.</p>
</section>

<section class="section register-section">
    <div class="register-layout">
        <aside class="event-summary">
            <span class="event-category category-<?= strtolower(htmlspecialchars($event['category'])) ?>">
                <?= htmlspecialchars($event['category']) ?>
            </span>
            <h2><?= htmlspecialchars($event['title']) ?></h2>
            <p><?= htmlspecialchars($event['description']) ?></p>
            <ul class="event-meta">
                <li>📅 <?= date('l, M j, Y', strtotime($event['event_date'])) ?></li>
                <li>🕐 <?= date('g:i A', strtotime($event['event_time'])) ?></li>
                <li>📍 <?= htmlspecialchars($event['location']) ?></li>
                <li>👥 <?= (int) $event['spots_left'] ?> spot(s) remaining</li>
            </ul>
        </aside>

        <div class="form-panel">
            <?php if ($isFull): ?>
                <div class="alert alert-warning">
                    This event is fully booked. Please choose another event.
                </div>
                <a href="events.php" class="btn btn-secondary">Back to Events</a>
            <?php else: ?>
                <div id="formAlert" class="alert hidden" role="alert"></div>

                <form id="registrationForm" novalidate>
                    <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" required
                               minlength="2" maxlength="100"
                               placeholder="e.g. Jane Doe" autocomplete="name">
                        <span class="error-message" id="full_name_error"></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required
                               placeholder="e.g. jane.doe@university.edu" autocomplete="email">
                        <span class="error-message" id="email_error"></span>
                    </div>

                    <div class="form-group">
                        <label for="student_id">Student ID <span class="required">*</span></label>
                        <input type="text" id="student_id" name="student_id" required
                               pattern="[A-Za-z0-9]{5,20}"
                               placeholder="e.g. STU2026001" autocomplete="off">
                        <span class="field-hint">5–20 alphanumeric characters</span>
                        <span class="error-message" id="student_id_error"></span>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required
                               placeholder="e.g. 0712345678 or +254712345678" autocomplete="tel">
                        <span class="error-message" id="phone_error"></span>
                    </div>

                    <div class="form-group">
                        <label for="dietary_notes">Dietary Requirements (optional)</label>
                        <textarea id="dietary_notes" name="dietary_notes" rows="3" maxlength="255"
                                  placeholder="Allergies or dietary preferences, if applicable"></textarea>
                        <span class="error-message" id="dietary_notes_error"></span>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            Submit Registration
                        </button>
                        <a href="events.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$extraScripts = ['assets/js/validation.js'];
require_once __DIR__ . '/includes/footer.php';
?>
