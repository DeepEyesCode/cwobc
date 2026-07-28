<?php
// Riverside Public Library - public catalog database connection.
// PHP 8.1+ makes mysqli throw on a bad query; turn that off so a failed lookup
// returns false and the page renders its own error text. The Objective 3 SQL-
// injection lab depends on the database error surfacing instead of a blank 500.
mysqli_report(MYSQLI_REPORT_OFF);

$dbHost    = "127.0.0.1";
$dbUser    = "root";
$dbPass    = getenv("MYSQL_ROOT_PASSWORD") ?: "rootp@ssw0rd123";
$catalogDb = "bookstore";

$conn = mysqli_connect($dbHost, $dbUser, $dbPass);
if (!$conn) {
    die("Catalog database unavailable.");
}
mysqli_select_db($conn, $catalogDb);

// Service banner - a realistic version-leaking header for the recon objective
// (header-inspection technique practice only; carries no flag).
header("X-Powered-By: Riverside-Library-CMS/2.1");
