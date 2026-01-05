<?php
/**
 * Root Entry Point - Redirects to public folder
 */

// Get the request URI
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Extract the base path
$base_path = str_replace('/index.php', '', $script_name);

// Extract URL after base path
$url = str_replace($base_path, '', $request_uri);
$url = trim($url, '/');

// Remove query string if present
if (($pos = strpos($url, '?')) !== false) {
    $url = substr($url, 0, $pos);
}

// Forward to public/index.php with the URL as query parameter
header('Location: ' . $base_path . '/public/index.php?url=' . urlencode($url));
exit;
