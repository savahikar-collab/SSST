
<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['student_id'];

$career_skills = [
    "software developer" => [
        "HTML", "CSS", "JavaScript", "PHP",
        "MySQL", "Python", "Git & GitHub",
        "Problem Solving"
    ],
    "web developer" => [
        "HTML", "CSS", "JavaScript", "PHP",
        "MySQL", "Git & GitHub", "Responsive Design"
    ],
    "data analyst" => [
        "Python", "SQL", "Excel", "Power BI",
        "Statistics", "Pandas", "Data Visualization"
    ],
    "web designer" => [
        "HTML", "CSS", "Figma", "UI/UX Design",
        "JavaScript", "Responsive Design"
    ],
    "cybersecurity analyst" => [
        "Networking", "Linux", "Python",
        "Cybersecurity Fundamentals", "SQL",
        "Ethical Hacking"
    ],
    "python developer" => [
        "Python", "OOP", "MySQL", "Django",
        "Flask", "Git & GitHub", "Problem Solving"
    ]
];

$stmt = mysqli_prepare(
    $conn,
    "SELECT career_goal FROM students WHERE id=?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$goal = strtolower(trim($student['career_goal'] ?? ''));
$recommended = $career_skills[$goal] ?? [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT skill_name FROM skills WHERE student_id=?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$added_skills = [];

while ($row = mysqli_fetch_assoc($result)) {
    $added_skills[] = strtolower(trim($row['skill_name']));
}

if (isset($_POST['add_skill'])) {

    $skill = trim($_POST['skill_name']);

    if ($skill !== "") {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM skills
             WHERE student_id=? AND LOWER(skill_name)=LOWER(?)"
        );

        mysqli_stmt_bind_param($check, "is", $id, $skill);
        mysqli_stmt_execute($check);

        if (mysqli_num_rows(mysqli_stmt_get_result($check)) == 0) {

            $insert = mysqli_prepare(
                $conn,
                "INSERT INTO skills (student_id, skill_name, progress)
                 VALUES (?, ?, 0)"
            );

            mysqli_stmt_bind_param($insert, "is", $id, $skill);
            mysqli_stmt_execute($insert);
        }
    }

    header("Location: recommended_skills.php?added=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recommended Skills | SmartSkill</title>
    <link rel="stylesheet" href="dashboard.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="main-container">

    <nav class="navbar">
        <div class="logo">🎓 SmartSkill</div>

        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="recommended_skills.php" class="active">Recommended Skills</a>
            <a href="my_skills.php">My Skills</a>
            <a href="courses.php">Courses</a>
            <a href="profile.php">My Profile</a>
        </div>

        <a href="logout.php" class="logout">Logout ↗</a>
    </nav>

    <section class="section">
        <h2>💡 Recommended Skills For You</h2>

        <p class="subtitle">
            Skills suggested according to your career goal.
        </p>

        <?php if (isset($_GET['added'])) { ?>
            <div class="success-message">
                Skill added successfully!
            </div>
        <?php } ?>

        <?php if (empty($goal)) { ?>

            <div class="empty-box">
                Please set your Career Goal from Dashboard first.
            </div>

        <?php } elseif (empty($recommended)) { ?>

            <div class="empty-box">
                Recommendations are not available for this career goal yet.
            </div>

        <?php } else { ?>

            <div class="skill-grid">

                <?php foreach ($recommended as $skill) {

                    $already_added = in_array(
                        strtolower(trim($skill)),
                        $added_skills
                    );
                ?>

                    <div class="skill-card">

                        <div class="skill-symbol">💡</div>

                        <h3>
                            <?php echo htmlspecialchars($skill); ?>
                        </h3>

                        <p class="skill-description">
                            Recommended skill for your career.
                        </p>

                        <?php if ($already_added) { ?>

                            <button class="added-button" disabled>
                                ✓ Added to My Skills
                            </button>

                        <?php } else { ?>

                            <form method="POST">
                                <input type="hidden"
                                    name="skill_name"
                                    value="<?php echo htmlspecialchars($skill); ?>">

                                <button type="submit" name="add_skill">
                                    Add to My Skills +
                                </button>
                            </form>

                        <?php } ?>

                    </div>

                <?php } ?>

            </div>

        <?php } ?>

    </section>

</div>

</body>
</html>
