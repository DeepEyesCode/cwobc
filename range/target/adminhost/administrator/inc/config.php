<?php
// Riverside Public Library - staff console database connection.
mysqli_report(MYSQLI_REPORT_OFF);

$dbHost  = "127.0.0.1";
$dbUser  = "root";
$dbPass  = getenv("MYSQL_ROOT_PASSWORD") ?: "rootp@ssw0rd123";
$adminDb = "administrator";

$conn = mysqli_connect($dbHost, $dbUser, $dbPass);
if (!$conn) {
    die("Admin database unavailable.");
}
mysqli_select_db($conn, $adminDb);
