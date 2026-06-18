<?php
require_once __DIR__ . '/../config/app.php';

if (!isset($pageTitle)) {
    $pageTitle = 'EventEase';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EventEase - Campus event discovery and registration platform">
    <title><?= htmlspecialchars($pageTitle) ?> | EventEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <nav class="nav-container">
            <a href="<?= url('index.php') ?>" class="logo">
                <span class="logo-icon">📅</span>
                EventEase
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="<?= url('index.php') ?>" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="<?= url('events.php') ?>" class="<?= basename($_SERVER['PHP_SELF']) === 'events.php' ? 'active' : '' ?>">Events</a></li>
                <li><a href="<?= url('admin/create-event.php') ?>" class="<?= str_contains($_SERVER['PHP_SELF'], 'admin') ? 'active' : '' ?>">Add Event</a></li>
            </ul>
        </nav>
    </header>
    <main class="main-content">
