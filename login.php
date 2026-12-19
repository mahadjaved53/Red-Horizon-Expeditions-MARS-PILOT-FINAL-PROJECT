<?php
// Login page: JavaScript provides quick field checks; PHP authenticates securely.
session_start();
require_once "db.php";

if (!empty($_SESSION["authenticated"])) {
    header("Location: intranet.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        $error = "Your session expired. Refresh the page and try again.";
    } elseif ($username === "" || $password === "") {
        $error = "Please enter both your User ID and password.";
    } else {
        // Prepared statement prevents submitted text from becoming SQL code.
        $stmt = $conn->prepare(
            "SELECT eu.username, eu.password_hash, e.employee_id,
                    e.first_name, e.last_name, e.job_title
             FROM employee_users eu
             INNER JOIN Employees e ON eu.employee_id = e.employee_id
             WHERE eu.username = ? LIMIT 1"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();

        // password_verify checks the typed password against its stored hash.
        if ($account && password_verify($password, $account["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["authenticated"] = true;
            $_SESSION["employee_id"] = (int)$account["employee_id"];
            $_SESSION["username"] = $account["username"];
            $_SESSION["employee_name"] = $account["first_name"] . " " . $account["last_name"];
            $_SESSION["job_title"] = $account["job_title"];
            header("Location: intranet.php");
            exit;
        } else {
            $error = "Invalid User ID or password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login | Red Horizon Expeditions</title>
    <link rel="stylesheet" href="employee.css">
    <script src="login-validation.js" defer></script>
</head>
<body class="login-page">
<header class="site-header">
    <a class="brand" href="index.php">RED HORIZON <span>EXPEDITIONS</span></a>
    <nav><a href="index.php">Public Website</a></nav>
</header>
<main class="login-shell">
<section class="login-card">
    <div class="planet-mark" aria-hidden="true">M</div>
    <p class="eyebrow">RESTRICTED EMPLOYEE ACCESS</p>
    <h1>Mission Control Login</h1>
    <p class="muted">Sign in with your employee credentials to access the intranet.</p>

    <?php if ($error !== ""): ?>
        <div class="alert" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="login.php" novalidate>
        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">
        <label for="username">User ID</label>
        <input type="text" id="username" name="username"
               value="<?php echo htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?>"
               autocomplete="username" placeholder="Enter your employee ID">
        <small class="field-error" id="usernameError"></small>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               autocomplete="current-password" placeholder="Enter your password">
        <small class="field-error" id="passwordError"></small>

        <button class="primary-button" type="submit">Access Employee Intranet</button>
        <p class="form-note">Authorized Red Horizon personnel only.</p>
    </form>
</section>
</main>
<footer class="site-footer"><p>&copy; <?php echo date("Y"); ?> Red Horizon Expeditions · Mission Control</p></footer>
</body>
</html>