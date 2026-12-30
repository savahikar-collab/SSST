
<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, name, password FROM students WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);

    if ($student && password_verify($password, $student['password'])) {

        session_regenerate_id(true);

        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];

        header("Location: dashboard.php");
        exit();

    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login | SmartSkill</title>

    <link rel="stylesheet" href="login.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="login-wrapper">

    <!-- Left Side -->
    <div class="login-left">

        <div class="brand">
            <div class="brand-icon">🎓</div>
            <span>SmartSkill</span>
        </div>

        <div class="left-content">

            <div class="illustration">🚀</div>

            <h1>Unlock Your<br>Learning Potential</h1>

            <p>
                Learn new skills, track your progress and
                move closer to your dream career.
            </p>

            <div class="feature-list">
                <div>✓ Track Your Skills</div>
                <div>✓ Explore Career Opportunities</div>
                <div>✓ Manage Your Achievements</div>
            </div>

        </div>

        <div class="left-footer">
            Learn Today. Lead Tomorrow.
        </div>

    </div>

    <!-- Right Side -->
    <div class="login-right">

        <div class="login-card">

            <div class="login-heading">
                <span class="welcome-label">WELCOME BACK</span>

                <h2>Student Login</h2>

                <p>
                    Sign in to continue your learning journey.
                </p>
            </div>

            <?php if ($message !== "") { ?>

                <div class="error-message">
                    ⚠️ <?php echo htmlspecialchars($message); ?>
                </div>

            <?php } ?>

            <form method="POST">

                <label>Email Address</label>

                <div class="input-box">
                    <span>✉️</span>

                    <input type="email"
                        name="email"
                        placeholder="Enter your email"
                        required>
                </div>

                <label>Password</label>

                <div class="input-box">
                    <span>🔒</span>

                    <input type="password"
                        name="password"
                        id="password"
                        placeholder="Enter your password"
                        required>

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword()">
                        Show
                    </button>
                </div>

                <button type="submit"
                    name="login"
                    class="login-button">
                    Login to Account →
                </button>

            </form>

            <div class="register-section">

                <p>Don't have an account?</p>

                <a href="registration.php">
                    Create New Account
                </a>

            </div>

            <div class="login-bottom">
                © 2026 Smart Student Skill Tracker
            </div>

        </div>

    </div>

</div>

<script>
function togglePassword() {

    const password = document.getElementById("password");
    const button = document.querySelector(".toggle-password");

    if (password.type === "password") {
        password.type = "text";
        button.textContent = "Hide";
    } else {
        password.type = "password";
        button.textContent = "Show";
    }
}
</script>

</body>
</html>
