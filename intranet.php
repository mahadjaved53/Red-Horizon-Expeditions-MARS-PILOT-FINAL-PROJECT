<?php
// Protected employee intranet: authentication is checked before any page output.
session_start();
if (empty($_SESSION["authenticated"]) || $_SESSION["authenticated"] !== true) {
    header("Location: login.php");
    exit;
}
require_once "db.php";

// Only allow known table names; never accept a table name from user input.
function getCount(mysqli $conn, string $table): int {
    $allowed = ["Tours", "Spacecraft", "Spaceports", "Employees"];
    if (!in_array($table, $allowed, true)) return 0;
    $result = $conn->query("SELECT COUNT(*) AS total FROM `" . $table . "`");
    return (int)$result->fetch_assoc()["total"];
}
$tours = getCount($conn, "Tours");
$craft = getCount($conn, "Spacecraft");
$ports = getCount($conn, "Spaceports");
$employees = getCount($conn, "Employees");

$name = htmlspecialchars($_SESSION["employee_name"] ?? "Employee", ENT_QUOTES, "UTF-8");
$title = htmlspecialchars($_SESSION["job_title"] ?? "Mission Staff", ENT_QUOTES, "UTF-8");
$user = htmlspecialchars($_SESSION["username"] ?? "", ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Intranet | Red Horizon</title>
    <link rel="stylesheet" href="employee.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="intranet.php">RED HORIZON <span>MISSION CONTROL</span></a>
    <nav aria-label="Employee navigation">
        <a href="#dashboard">Dashboard</a>
        <a href="#resources">HR Resources</a>
        <a class="nav-logout" href="logout.php">Log out</a>
    </nav>
</header>

<main class="dashboard">
    <section class="welcome-panel" id="dashboard">
        <div>
            <p class="eyebrow">EMPLOYEE INTRANET · SECURE AREA</p>
            <h1>Welcome aboard, <?php echo $name; ?>.</h1>
            <p><?php echo $title; ?> · User ID: <?php echo $user; ?></p>
            <p class="welcome-copy">Mission resources, operational summaries, and crew notices in one place.</p>
        </div>
        <div class="mars-orb" aria-hidden="true"></div>
    </section>

    <section class="section-block">
        <div class="section-heading">
            <div><p class="eyebrow">LIVE DATABASE SUMMARY</p><h2>Expedition overview</h2></div>
            <span class="status-pill">Database connected</span>
        </div>
        <div class="stat-grid">
            <article class="stat-card"><span class="stat-label">Tour packages</span><strong><?php echo $tours; ?></strong><span class="stat-detail">Records in Tours</span></article>
            <article class="stat-card"><span class="stat-label">Spacecraft</span><strong><?php echo $craft; ?></strong><span class="stat-detail">Registered fleet records</span></article>
            <article class="stat-card"><span class="stat-label">Spaceports</span><strong><?php echo $ports; ?></strong><span class="stat-detail">Registered launch locations</span></article>
            <article class="stat-card"><span class="stat-label">Employees</span><strong><?php echo $employees; ?></strong><span class="stat-detail">Employee records</span></article>
        </div>
        <p class="data-note">These figures are retrieved directly from your red_horizon_mars MySQL database.</p>
    </section>

    <section class="section-block" id="resources">
        <div class="section-heading"><div><p class="eyebrow">CREW SUPPORT</p><h2>Employee resources</h2></div></div>
        <div class="resource-grid">
            <article class="resource-card"><span class="resource-icon">HR</span><h3>Human Resources</h3><p>Review leave requests, employee policies, and crew contact procedures.</p><a href="mailto:hr@redhorizon.example?subject=Employee%20HR%20Request">Contact HR</a></article>
            <article class="resource-card"><span class="resource-icon">!</span><h3>Mission Safety &amp; Conduct</h3><p>Review spacecraft safety procedures, emergency protocols, and responsible equipment use.</p><a href="mailto:safety@redhorizon.example?subject=Safety%20Policy%20Request">Request safety policies</a></article>
            <article class="resource-card"><span class="resource-icon">DOC</span><h3>Interplanetary Asset Agreement</h3><p>Fictional company policy covering spacecraft custody, authorized routes, and return procedures.</p><a href="mailto:legal@redhorizon.example?subject=Asset%20Agreement">Request HR document</a></article>
        </div>
    </section>

    <section class="notice-panel">
        <strong>Mission Control reminder</strong>
        <p>Never operate or relocate a company spacecraft without documented authorization. Unauthorized interplanetary joyrides are strictly prohibited.</p>
    </section>
</main>
<footer class="site-footer"><p>&copy; <?php echo date("Y"); ?> Red Horizon Expeditions · Internal employee portal</p><a href="logout.php">Secure logout</a></footer>
</body>
</html>