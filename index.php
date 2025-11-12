<?php
// Get the requested page from URL (e.g. ?page=about)
$page = $_GET['page'] ?? 'home';
$activePage = $page;

// Define which content file to load
$contentFile = "pages/{$page}.php";

// Check if the file exists, otherwise show a simple error
if (!file_exists($contentFile)) {
    $contentFile = null;
}

// Include layout (this will automatically include header, content, footer)
$content = $contentFile;
include 'layout.php';
