<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Add Event';
$errors = [];
$success = false;
$formData = [
    'title' => '',
    'description' => '',
    'category' => 'Workshop',
    'event_date' => '',
    'event_time' => '',
    'location' => '',
    'capacity' => 50,
];

$categories = ['Workshop', 'Seminar', 'Sports', 'Social', 'Career', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'category' => $_POST['category'] ?? 'Other',
        'event_date' => trim($_POST['event_date'] ?? ''),
        'event_time' => trim($_POST['event_time'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'capacity' => filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT) ?: 0,
    ];

    if ($formData['title'] === '' || strlen($formData['title']) < 3) {
        $errors[] = 'Title must be at least 3 characters.';
    }
    if ($formData['description'] === '' || strlen($formData['description']) < 10) {
        $errors[] = 'Description must be at least 10 characters.';
    }
    if (!in_array($formData['category'], $categories, true)) {
        $errors[] = 'Invalid category selected.';
    }
    if ($formData['event_date'] === '' || strtotime($formData['event_date']) === false) {
        $errors[] = 'A valid event date is required.';
    }
    if ($formData['event_time'] === '') {
        $errors[] = 'Event time is required.';
    }
    if ($formData['location'] === '') {
        $errors[] = 'Location is required.';
    }
    if ($formData['capacity'] < 1 || $formData['capacity'] > 1000) {
        $errors[] = 'Capacity must be between 1 and 1000.';
    }

    if (empty($errors)) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO events (title, description, category, event_date, event_time, location, capacity)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $formData['title'],
            $formData['description'],
            $formData['category'],
            $formData['event_date'],
            $formData['event_time'],
            $formData['location'],
            $formData['capacity'],
        ]);
        $success = true;
        $formData = [
            'title' => '',
            'description' => '',
            'category' => 'Workshop',
            'event_date' => '',
            'event_time' => '',
            'location' => '',
            'capacity' => 50,
        ];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <h1>Create New Event</h1>
    <p>Add a campus event for students to discover and register.</p>
</section>

<section class="section">
    <div class="form-panel form-panel-centered">
        <?php if ($success): ?>
            <div class="alert alert-success">
                Event created successfully! <a href="<?= url('events.php') ?>">View all events</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="title">Event Title <span class="required">*</span></label>
                <input type="text" id="title" name="title" required minlength="3" maxlength="150"
                       value="<?= htmlspecialchars($formData['title']) ?>">
            </div>

            <div class="form-group">
                <label for="description">Description <span class="required">*</span></label>
                <textarea id="description" name="description" rows="4" required minlength="10"><?= htmlspecialchars($formData['description']) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category">Category <span class="required">*</span></label>
                    <select id="category" name="category" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $formData['category'] === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="capacity">Capacity <span class="required">*</span></label>
                    <input type="number" id="capacity" name="capacity" required min="1" max="1000"
                           value="<?= (int) $formData['capacity'] ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="event_date">Date <span class="required">*</span></label>
                    <input type="date" id="event_date" name="event_date" required
                           value="<?= htmlspecialchars($formData['event_date']) ?>">
                </div>
                <div class="form-group">
                    <label for="event_time">Time <span class="required">*</span></label>
                    <input type="time" id="event_time" name="event_time" required
                           value="<?= htmlspecialchars($formData['event_time']) ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="location">Location <span class="required">*</span></label>
                <input type="text" id="location" name="location" required maxlength="200"
                       value="<?= htmlspecialchars($formData['location']) ?>">
            </div>

            <button type="submit" class="btn btn-primary">Create Event</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
