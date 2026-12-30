
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['student_id'];
$name = $_SESSION['student_name'] ?? 'Student';

// Student information
$stmt = mysqli_prepare(
    $conn,
    "SELECT name, career_goal FROM students WHERE id=?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$student) {
    die("Student not found.");
}

$name = $student['name'];
$_SESSION['student_name'] = $name;
$career_goal = $student['career_goal'] ?: 'Not Set';

// Skill statistics
$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total,
            COALESCE(AVG(progress),0) AS average_progress,
            COALESCE(SUM(CASE WHEN progress=100 THEN 1 ELSE 0 END),0) AS completed
     FROM skills WHERE student_id=?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$skill_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$total_skills = (int)$skill_data['total'];
$completed_skills = (int)$skill_data['completed'];
$overall_progress = round($skill_data['average_progress']);
$remaining_skills = $total_skills - $completed_skills;

// Course statistics
$stmt = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total FROM courses WHERE student_id=?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$course_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$total_courses = (int)$course_data['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | SmartSkill</title>
    <link rel="stylesheet" href="dashboard.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="main-container">

    <!-- Navigation -->
    <nav class="navbar">

        <div class="logo">🎓 SmartSkill</div>

        <div class="nav-links">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="recommended_skills.php">Recommended Skills</a>
            <a href="my_skills.php">My Skills</a>
            <a href="courses.php">Courses</a>
            <a href="profile.php">My Profile</a>
        </div>

        <a href="logout.php" class="logout">Logout ↗</a>

    </nav>

    <!-- Welcome Banner -->
    <section class="welcome">

        <div class="welcome-content">

            <span class="welcome-tag">YOUR LEARNING JOURNEY</span>

            <h1>
                Welcome back, 
                <?php echo htmlspecialchars($name); ?>! 👋
            </h1>

            <p>
                Every skill you learn brings you one step closer
                to your dream career. Keep growing!
            </p>

            <a href="recommended_skills.php" class="welcome-btn">
                Explore Recommended Skills →
            </a>

        </div>

        <div class="welcome-illustration">🚀</div>

    </section>

    <!-- Career Goal -->
    <section class="career-box">

        <div class="career-icon">🎯</div>

        <div>
            <p class="career-label">MY CAREER GOAL</p>

            <h2>
                <?php echo htmlspecialchars($career_goal); ?>
            </h2>

            <p>Stay focused and work towards your dream career.</p>
        </div>

        <a href="profile.php" class="edit-goal">View Profile →</a>

    </section>

    <!-- Statistics -->
    <section class="stats-heading">
        <h2>Your Learning Overview</h2>
        <p>Track your learning progress at a glance.</p>
    </section>

    <section class="stats">

        <div class="stat-card blue-card">
            <div class="stat-top">
                <span>📚</span>
                <small>SKILLS</small>
            </div>
            <h2><?php echo $total_skills; ?></h2>
            <p>Total Skills Added</p>
        </div>

        <div class="stat-card purple-card">
            <div class="stat-top">
                <span>🏆</span>
                <small>COURSES</small>
            </div>
            <h2><?php echo $total_courses; ?></h2>
            <p>Courses & Certificates</p>
        </div>

        <div class="stat-card green-card">
            <div class="stat-top">
                <span>🎯</span>
                <small>PROGRESS</small>
            </div>
            <h2><?php echo $overall_progress; ?>%</h2>
            <p>Overall Skill Progress</p>
        </div>

    </section>

    <!-- Progress Overview -->
    <section class="progress-section">

        <div class="section-heading">
            <div>
                <h2>📊 Learning Progress</h2>
                <p>Your personal skill development summary.</p>
            </div>

            <a href="my_skills.php">View My Skills →</a>
        </div>

        <div class="progress-layout">

            <div class="progress-info">
                <span>Overall Progress</span>
                <h2><?php echo $overall_progress; ?>%</h2>

                <div class="main-progress">
                    <div class="main-progress-fill"
                         style="width:<?php echo $overall_progress; ?>%">
                    </div>
                </div>

                <p>Keep learning and improving your skills!</p>
            </div>

            <div class="progress-details">

                <div class="detail-item">
                    <span class="detail-dot completed-dot"></span>
                    <div>
                        <h3><?php echo $completed_skills; ?></h3>
                        <p>Completed Skills</p>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-dot remaining-dot"></span>
                    <div>
                        <h3><?php echo $remaining_skills; ?></h3>
                        <p>Skills In Progress / Pending</p>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- Quick Actions -->
    <section class="quick-section">

        <div class="section-heading">
            <div>
                <h2>⚡ Quick Actions</h2>
                <p>Continue your learning journey.</p>
            </div>
        </div>

        <div class="quick-grid">

            <a href="recommended_skills.php" class="quick-card">
                <div class="quick-icon icon-blue">💡</div>
                <h3>Recommended Skills</h3>
                <p>Discover skills related to your career goal.</p>
                <span>Explore Skills →</span>
            </a>

            <a href="my_skills.php" class="quick-card">
                <div class="quick-icon icon-green">📈</div>
                <h3>My Skills</h3>
                <p>Manage your skills and update your progress.</p>
                <span>Track Progress →</span>
            </a>

            <a href="courses.php" class="quick-card">
                <div class="quick-icon icon-purple">🏅</div>
                <h3>Courses & Certificates</h3>
                <p>Maintain your learning and certificate records.</p>
                <span>View Courses →</span>
            </a>

        </div>

    </section>

    <!-- Motivation -->
    <section class="motivation">

        <div class="quote-icon">“</div>

        <div>
            <h2>Keep Learning, Keep Growing!</h2>
            <p>
                Success is the sum of small efforts repeated every day.
            </p>
        </div>

        <div class="motivation-icon">🌟</div>

    </section>

    <footer>
        © 2026 Smart Student Skill Tracker
        <span>Designed for Learning & Growth 🚀</span>
    </footer>

</div>

</body>
</html>
