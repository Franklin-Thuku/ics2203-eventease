<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

$eventId = filter_var($input['event_id'] ?? null, FILTER_VALIDATE_INT);
$fullName = trim($input['full_name'] ?? '');
$email = trim($input['email'] ?? '');
$studentId = trim($input['student_id'] ?? '');
$phone = trim($input['phone'] ?? '');
$dietaryNotes = trim($input['dietary_notes'] ?? '');

$errors = [];

if (!$eventId) {
    $errors['event_id'] = 'Invalid event selected.';
}
if ($fullName === '' || strlen($fullName) < 2) {
    $errors['full_name'] = 'Full name must be at least 2 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if (!preg_match('/^[A-Za-z0-9]{5,20}$/', $studentId)) {
    $errors['student_id'] = 'Student ID must be 5–20 alphanumeric characters.';
}
if (!preg_match('/^(\+?[0-9]{10,15})$/', preg_replace('/[\s\-()]/', '', $phone))) {
    $errors['phone'] = 'Please enter a valid phone number.';
}
if (strlen($dietaryNotes) > 255) {
    $errors['dietary_notes'] = 'Dietary notes must be 255 characters or fewer.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Validation failed.', 'errors' => $errors]);
    exit;
}

try {
    $pdo = getDBConnection();

    $eventStmt = $pdo->prepare("
        SELECT e.id, e.capacity, COUNT(r.id) AS registered_count
        FROM events e
        LEFT JOIN registrations r ON e.id = r.event_id
        WHERE e.id = ?
        GROUP BY e.id
    ");
    $eventStmt->execute([$eventId]);
    $event = $eventStmt->fetch();

    if (!$event) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Event not found.']);
        exit;
    }

    if ((int) $event['registered_count'] >= (int) $event['capacity']) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'This event is fully booked.']);
        exit;
    }

    $insertStmt = $pdo->prepare("
        INSERT INTO registrations (event_id, full_name, email, student_id, phone, dietary_notes)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $insertStmt->execute([
        $eventId,
        $fullName,
        $email,
        $studentId,
        $phone,
        $dietaryNotes !== '' ? $dietaryNotes : null,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! You will receive a confirmation at ' . $email . '.',
    ]);
} catch (PDOException $e) {
    if ((int) $e->getCode() === 23000) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'You are already registered for this event.']);
        exit;
    }

    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
}
