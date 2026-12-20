<?php
// Chapter 13: Functions and shared values.
// The session stores the administrator login between pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// FINAL PROJECT TASK: Replace this name with your full name.
$name = 'Kahlil Nash'; // Wrote my full name

function is_administrator(): bool {
    return isset($_SESSION['administrator']) && $_SESSION['administrator'] === true;
}

// Escape text when it is displayed in HTML (not before saving it).
function escape_html(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
