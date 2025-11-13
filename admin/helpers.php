<?php
function getBaseURL(): string {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];

    // Remove the script filename (e.g., /index.php)
    $path = rtrim(dirname($script), '/\\');

    return "$protocol://$host$path";
}

function generateResetLink(string $token): string {
    return getBaseURL() . "/reset-password?token=$token";
}
