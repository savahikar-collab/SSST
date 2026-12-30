
<?php
include "db.php";

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO students (name, email, password)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php");
        exit();
    } else {
        $message = "Email already registered or registration failed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Student Registration</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" onsubmit="return validateRegister()">

        <input type="text" name="name" id="name"
        placeholder="Enter Full Name" required>

        <input type="email" name="email" id="email"
        placeholder="Enter Email" required>

        <input type="password" name="password" id="password"
        placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <p>Already registered?
        <a href="login.php">Login Here</a>
    </p>
</div>

<script src="script.js"></script>
</body>
</html>
