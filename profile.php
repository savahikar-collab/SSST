
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['student_id'];
$message = "";
$message_type = "";

// Get student information
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, email, career_goal FROM students WHERE id=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$student) {
    die("Student profile not found.");
}

// Update profile
if (isset($_POST['update_profile'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter valid details.";
        $message_type = "error";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE students SET name=?, email=? WHERE id=?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['student_name'] = $name;

            $student['name'] = $name;
            $student['email'] = $email;

            $message = "Profile updated successfully!";
            $message_type = "success";

        } else {

            $message = "Email may already be registered.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Profile | SmartSkill</title>

    <link rel="stylesheet" href="dashboard.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        .profile-container {
            max-width: 950px;
            margin: 35px auto;
        }

        /* Profile Banner */

        .profile-header {
            background: linear-gradient(120deg, #1746a2, #4385ed);
            color: white;
            padding: 45px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(36, 88, 198, 0.15);
        }

        .profile-avatar {
            width: 105px;
            height: 105px;
            margin: auto auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.18);
            border: 3px solid rgba(255,255,255,0.5);
            border-radius: 50%;
            font-size: 55px;
        }

        .profile-header h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .profile-header p {
            color: #e2ecff;
            font-size: 15px;
        }

        /* Information Card */

        .profile-details {
            margin-top: 28px;
            padding: 35px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 22px rgba(30,60,100,0.06);
            border: 1px solid #e9eef6;
        }

        .profile-details h2 {
            color: #2458a8;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .profile-subtitle {
            color: #8993a5;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .profile-details label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #52627a;
            margin: 18px 0 8px;
        }

        .profile-details input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dce3ee;
            border-radius: 9px;
            font-size: 14px;
            color: #263651;
            background: #fff;
            outline: none;
        }

        .profile-details input:focus {
            border-color: #347be8;
            box-shadow: 0 0 0 3px rgba(52,123,232,0.10);
        }

        .profile-details input[readonly] {
            background: #f3f6fb;
            color: #7d899d;
            cursor: not-allowed;
        }

        /* Messages */

        .message {
            padding: 14px 17px;
            border-radius: 9px;
            margin: 20px 0;
            font-size: 14px;
        }

        .message.success {
            background: #e5f7ed;
            color: #198754;
        }

        .message.error {
            background: #fff0f0;
            color: #d64545;
        }

        /* Buttons */

        .profile-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .profile-actions button {
            border: none;
            background: #2861bd;
            color: white;
            padding: 14px 24px;
            border-radius: 9px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .profile-actions button:hover {
            background: #17458f;
        }

        .profile-back {
            text-decoration: none;
            background: #eaf1ff;
            color: #2458a8;
            padding: 14px 22px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 14px;
        }

        .profile-back:hover {
            background: #dce8ff;
        }

        @media(max-width:600px) {

            .profile-container {
                margin: 20px auto;
            }

            .profile-details {
                padding: 22px;
            }

            .profile-header h1 {
                font-size: 24px;
            }

            .profile-actions {
                flex-direction: column;
            }

            .profile-actions button,
            .profile-back {
                text-align: center;
                width: 100%;
            }
        }

    </style>

</head>

<body>

<div class="main-container">

    <nav class="navbar">

        <div class="logo">🎓 SmartSkill</div>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="recommended_skills.php">Recommended Skills</a>
            <a href="my_skills.php">My Skills</a>
            <a href="courses.php">Courses</a>
            <a href="profile.php" class="active">My Profile</a>
        </div>

        <a href="logout.php" class="logout">Logout ↗</a>

    </nav>

    <div class="profile-container">

        <!-- Profile Header -->

        <div class="profile-header">

            <div class="profile-avatar">👨‍🎓</div>

            <h1>
                <?php echo htmlspecialchars($student['name']); ?>
            </h1>

            <p>Student Profile | SmartSkill</p>

        </div>

        <!-- Profile Information -->

        <div class="profile-details">

            <h2>👤 Personal Information</h2>

            <p class="profile-subtitle">
                View and update your personal account information.
            </p>

            <?php if ($message !== "") { ?>

                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php } ?>

            <form method="POST">

                <label>Student ID</label>

                <input type="text"
                    value="<?php echo (int)$student['id']; ?>"
                    readonly>

                <label>Full Name</label>

                <input type="text"
                    name="name"
                    value="<?php echo htmlspecialchars($student['name']); ?>"
                    required>

                <label>Email Address</label>

                <input type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($student['email']); ?>"
                    required>

                <label>Career Goal</label>

                <input type="text"
                    value="<?php echo htmlspecialchars($student['career_goal'] ?: 'Not Set'); ?>"
                    readonly>

                <div class="profile-actions">

                    <button type="submit" name="update_profile">
                        Save Changes ✓
                    </button>

                    <a href="dashboard.php" class="profile-back">
                        ← Back to Dashboard
                    </a>

                </div>

            </form>

        </div>

    </div>

    <footer>
        © 2026 Smart Student Skill Tracker
        <span>Keep Learning, Keep Growing 🚀</span>
    </footer>

</div>

</body>
</html>
