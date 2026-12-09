
<?php
include "../db.php";

$message = "";

$volunteer_id = (int)($_GET["volunteer_id"] ?? 0);
$old_skill = $_GET["skill"] ?? "";

if ($volunteer_id <= 0 || $old_skill === "") {
    die("Invalid volunteer ID or skill.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT Skill FROM volunteer_skills WHERE Volunteer_ID = ? AND Skill = ?"
);
mysqli_stmt_bind_param($stmt, "is", $volunteer_id, $old_skill);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$record = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$record) {
    die("Volunteer skill not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_skill = trim($_POST["skill"] ?? "");

    if ($new_skill === "") {
        $message = "Please enter a skill.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE volunteer_skills
             SET Skill = ?
             WHERE Volunteer_ID = ? AND Skill = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sis",
            $new_skill,
            $volunteer_id,
            $old_skill
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "This volunteer already has that skill.";
            } else {
                $message = "Error updating skill: " . mysqli_stmt_error($stmt);
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Volunteer Skill</title>
</head>
<body>

<h2>Edit Volunteer Skill</h2>

<p>Volunteer ID: <?php echo $volunteer_id; ?></p>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form method="POST">
    <label>Skill:</label><br>

    <input
        type="text"
        name="skill"
        maxlength="100"
        value="<?php echo htmlspecialchars($_POST["skill"] ?? $old_skill); ?>"
        required
    >

    <br><br>
    <button type="submit">Update Skill</button>
</form>

<br>
<a href="index.php">Back to Volunteer Skills</a>

</body>
</html>
