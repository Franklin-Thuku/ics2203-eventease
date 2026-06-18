<?php
/**
 * Application-wide path helpers for EventEase.
 */

$scriptPath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$isAdminPage = str_ends_with($scriptPath, '/admin');
$basePath = $isAdminPage ? '..' : '.';

function url(string $path): string
{
    global $basePath;
    return $basePath . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url($path);
}
