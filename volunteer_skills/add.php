
<?php
include "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $volunteer_id = (int)($_POST["volunteer_id"] ?? 0);
    $skill = trim($_POST["skill"] ?? "");

    if ($volunteer_id <= 0 || $skill === "") {
        $message = "Please select a volunteer and enter a skill.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO volunteer_skills (Volunteer_ID, Skill)
             VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "is", $volunteer_id, $skill);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "This volunteer already has this skill.";
            } else {
                $message = "Error adding skill: " . mysqli_stmt_error($stmt);
            }
        }

        mysqli_stmt_close($stmt);
    }
}

$volunteers = mysqli_query(
    $conn,
    "SELECT Volunteer_ID, First_Name, Last_Name
     FROM volunteer
     ORDER BY First_Name"
);

if (!$volunteers) {
    die("Could not load volunteers: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Volunteer Skill</title>
</head>
<body>

<h2>Add Volunteer Skill</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form method="POST">

    <label>Select Volunteer:</label><br>
    <select name="volunteer_id" required>
        <option value="">-- Select Volunteer --</option>

        <?php while ($v = mysqli_fetch_assoc($volunteers)) { ?>
            <option value="<?php echo (int)$v["Volunteer_ID"]; ?>">
                <?php
                echo (int)$v["Volunteer_ID"] . " - " .
                     htmlspecialchars($v["First_Name"] . " " . $v["Last_Name"]);
                ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Skill:</label><br>
    <input type="text" name="skill" maxlength="100"
           placeholder="e.g. Teaching" required>

    <br><br>

    <button type="submit">Save Skill</button>

</form>

<br>
<a href="index.php">Back to Volunteer Skills</a>

</body>
</html>
