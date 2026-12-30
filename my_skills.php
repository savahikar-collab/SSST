
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['student_id'];

// Update progress
if (isset($_POST['update_progress'])) {

    $skill_id = (int)$_POST['skill_id'];
    $progress = (int)$_POST['progress'];

    if ($progress >= 0 && $progress <= 100) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE skills SET progress=?
             WHERE id=? AND student_id=?"
        );

        mysqli_stmt_bind_param(
            $stmt, "iii", $progress, $skill_id, $id
        );

        mysqli_stmt_execute($stmt);
    }

    header("Location: my_skills.php?updated=1");
    exit();
}

// Delete skill
if (isset($_POST['delete_skill'])) {

    $skill_id = (int)$_POST['skill_id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM skills WHERE id=? AND student_id=?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $skill_id, $id);
    mysqli_stmt_execute($stmt);

    header("Location: my_skills.php?deleted=1");
    exit();
}

// Get skills
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM skills WHERE student_id=? ORDER BY id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$skills = [];
$total_progress = 0;
$completed = 0;

while ($skill = mysqli_fetch_assoc($result)) {
    $skills[] = $skill;
    $total_progress += (int)$skill['progress'];

    if ((int)$skill['progress'] == 100) {
        $completed++;
    }
}

$total_skills = count($skills);

$overall_progress = $total_skills > 0
    ? round($total_progress / $total_skills)
    : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Skills | SmartSkill</title>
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
            <a href="my_skills.php" class="active">My Skills</a>
            <a href="courses.php">Courses</a>
            <a href="profile.php">My Profile</a>
        </div>

        <a href="logout.php" class="logout">Logout ↗</a>

    </nav>

    <section class="welcome">
        <div>
            <span class="welcome-tag">MY LEARNING JOURNEY</span>

            <h1>My Skills 📚</h1>

            <p>
                Track your skills, improve your knowledge
                and achieve your learning goals.
            </p>
        </div>

        <div class="welcome-illustration">📈</div>
    </section>

    <?php if (isset($_GET['updated'])) { ?>
        <div class="success-message">
            Skill progress updated successfully!
        </div>
    <?php } ?>

    <?php if (isset($_GET['deleted'])) { ?>
        <div class="success-message">
            Skill deleted successfully!
        </div>
    <?php } ?>

    <section class="stats">

        <div class="stat-card blue-card">
            <div class="stat-top">
                <span>📚</span>
                <small>TOTAL SKILLS</small>
            </div>
            <h2><?php echo $total_skills; ?></h2>
            <p>Skills Added</p>
        </div>

        <div class="stat-card green-card">
            <div class="stat-top">
                <span>🏆</span>
                <small>COMPLETED</small>
            </div>
            <h2><?php echo $completed; ?></h2>
            <p>Skills Completed</p>
        </div>

        <div class="stat-card purple-card">
            <div class="stat-top">
                <span>🎯</span>
                <small>PROGRESS</small>
            </div>
            <h2><?php echo $overall_progress; ?>%</h2>
            <p>Overall Skill Progress</p>
        </div>

    </section>

    <section class="section">

        <h2>📊 Track Your Skills</h2>

        <p class="subtitle">
            Update your learning progress for every skill.
        </p>

        <?php if (empty($skills)) { ?>

            <div class="empty-box">
                No skills added yet.
                Visit Recommended Skills to add skills.
                <br><br>
                <a href="recommended_skills.php">
                    Explore Recommended Skills →
                </a>
            </div>

        <?php } else { ?>

            <div class="skill-grid">

                <?php foreach ($skills as $skill) { ?>

                    <div class="skill-card">

                        <div class="skill-symbol">📘</div>

                        <h3>
                            <?php echo htmlspecialchars($skill['skill_name']); ?>
                        </h3>

                        <h2>
                            <?php echo (int)$skill['progress']; ?>%
                        </h2>

                        <div class="progress">
                            <div class="progress-bar"
                                style="width:<?php echo max(0, min(100, (int)$skill['progress'])); ?>%">
                            </div>
                        </div>

                        <form method="POST">

                            <input type="hidden"
                                name="skill_id"
                                value="<?php echo (int)$skill['id']; ?>">

                            <label>Update Progress (%)</label>

                            <input type="number"
                                name="progress"
                                min="0"
                                max="100"
                                value="<?php echo (int)$skill['progress']; ?>"
                                required>

                            <button type="submit" name="update_progress">
                                Update Progress
                            </button>

                        </form>

                        <form method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this skill?');">

                            <input type="hidden"
                                name="skill_id"
                                value="<?php echo (int)$skill['id']; ?>">

                            <button type="submit"
                                name="delete_skill"
                                class="delete-skill-btn">
                                Delete Skill
                            </button>

                        </form>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    </section>

    <footer>
        © 2026 Smart Student Skill Tracker
        <span>Keep Improving Every Day 🚀</span>
    </footer>

</div>

</body>
</html>

