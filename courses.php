
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['student_id'];

// Add course
if (isset($_POST['add_course'])) {

    $course = trim($_POST['course_name']);
    $certificate = trim($_POST['certificate']);

    if ($course !== "") {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO courses (student_id, course_name, certificate)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "iss", $id, $course, $certificate
        );

        mysqli_stmt_execute($stmt);
    }

    header("Location: courses.php?added=1");
    exit();
}

// Delete course
if (isset($_POST['delete_course'])) {

    $course_id = (int)$_POST['course_id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM courses WHERE id=? AND student_id=?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $course_id, $id);
    mysqli_stmt_execute($stmt);

    header("Location: courses.php?deleted=1");
    exit();
}

// Fetch courses
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM courses WHERE student_id=? ORDER BY id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$courses = [];

while ($course = mysqli_fetch_assoc($result)) {
    $courses[] = $course;
}

$total_courses = count($courses);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courses | SmartSkill</title>
    <link rel="stylesheet" href="dashboard.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="main-container">

    <nav class="navbar">

        <div class="logo">🎓 SmartSkill</div>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="recommended_skills.php">Recommended Skills</a>
            <a href="my_skills.php">My Skills</a>
            <a href="courses.php" class="active">Courses</a>
            <a href="profile.php">My Profile</a>
        </div>

        <a href="logout.php" class="logout">Logout ↗</a>

    </nav>

    <section class="welcome">

        <div>
            <span class="welcome-tag">LEARN AND ACHIEVE</span>

            <h1>My Courses & Certificates 🏆</h1>

            <p>
                Keep all your learning achievements
                and certificates organized in one place.
            </p>
        </div>

        <div class="welcome-illustration">🎓</div>

    </section>

    <?php if (isset($_GET['added'])) { ?>
        <div class="success-message">
            Course added successfully!
        </div>
    <?php } ?>

    <?php if (isset($_GET['deleted'])) { ?>
        <div class="success-message">
            Course deleted successfully!
        </div>
    <?php } ?>

    <section class="stats">

        <div class="stat-card blue-card">
            <div class="stat-top">
                <span>📚</span>
                <small>MY LEARNING</small>
            </div>
            <h2><?php echo $total_courses; ?></h2>
            <p>Total Courses & Certificates</p>
        </div>

    </section>

    <section class="section">

        <h2>➕ Add New Course</h2>

        <p class="subtitle">
            Enter your course and certificate details below.
        </p>

        <div class="course-form-panel">

            <form method="POST" class="new-course-form">

                <label>Course Name</label>

                <input type="text"
                    name="course_name"
                    placeholder="Example: Python Programming"
                    required>

                <label>Certificate Name</label>

                <input type="text"
                    name="certificate"
                    placeholder="Example: Python Completion Certificate">

                <button type="submit" name="add_course">
                    Add Course +
                </button>

            </form>

        </div>

    </section>

    <section class="section">

        <h2>🏅 My Learning Achievements</h2>

        <p class="subtitle">
            Your saved courses and certificates.
        </p>

        <?php if (empty($courses)) { ?>

            <div class="empty-box">
                No courses added yet. Add your first course above!
            </div>

        <?php } else { ?>

            <div class="course-grid">

                <?php foreach ($courses as $course) { ?>

                    <div class="course-card">

                        <div class="course-symbol">🏆</div>

                        <h3>
                            <?php echo htmlspecialchars($course['course_name']); ?>
                        </h3>

                        <p class="certificate-text">
                            Certificate:
                            <?php echo htmlspecialchars(
                                $course['certificate'] ?: 'Not added'
                            ); ?>
                        </p>

                        <form method="POST"
                            onsubmit="return confirm('Delete this course?');">

                            <input type="hidden"
                                name="course_id"
                                value="<?php echo (int)$course['id']; ?>">

                            <button type="submit"
                                name="delete_course"
                                class="delete-course-btn">
                                Delete Course
                            </button>

                        </form>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    </section>

    <footer>
        © 2026 Smart Student Skill Tracker
        <span>Keep Learning, Keep Growing 🚀</span>
    </footer>

</div>

</body>
</html>
