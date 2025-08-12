<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "techcad_jobs";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Helper functions
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateRandomFileName($originalName) {
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    return uniqid('resume_') . '_' . time() . '.' . $extension;
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

function formatDateTime($datetime) {
    return date('M d, Y h:i A', strtotime($datetime));
}

function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">Pending</span>',
        'reviewed' => '<span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">Reviewed</span>',
        'interview' => '<span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm font-medium rounded-full">Interview</span>',
        'hired' => '<span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">Hired</span>',
        'rejected' => '<span class="px-3 py-1 bg-red-100 text-red-800 text-sm font-medium rounded-full">Rejected</span>'
    ];
    
    return isset($badges[$status]) ? $badges[$status] : $badges['pending'];
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');
?>
