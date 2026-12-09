
<?php
include "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $project_id = (int)($_POST["project_id"] ?? 0);
    $volunteer_id = (int)($_POST["volunteer_id"] ?? 0);
    $role = trim($_POST["role"] ?? "");
    $assigned_date = $_POST["assigned_date"] ?? "";

    if ($project_id <= 0 || $volunteer_id <= 0) {
        $message = "Please select a project and a volunteer.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO project_volunteer
             (Project_ID, Volunteer_ID, Role, Assigned_Date)
             VALUES (?, ?, NULLIF(?, ''), NULLIF(?, ''))"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iiss",
            $project_id,
            $volunteer_id,
            $role,
            $assigned_date
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "This volunteer is already assigned to this project.";
            } else {
                $message = "Error: " . mysqli_stmt_error($stmt);
            }
        }

        mysqli_stmt_close($stmt);
    }
}

$projects = mysqli_query(
    $conn,
    "SELECT Project_ID, Project_Name FROM project ORDER BY Project_Name"
);

$volunteers = mysqli_query(
    $conn,
    "SELECT Volunteer_ID, First_Name, Last_Name FROM volunteer ORDER BY First_Name"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Volunteer</title>
</head>
<body>

<h2>Assign Volunteer to Project</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form method="POST">

    <label>Select Project:</label><br>
    <select name="project_id" required>
        <option value="">-- Select Project --</option>
        <?php while ($p = mysqli_fetch_assoc($projects)) { ?>
            <option value="<?php echo (int)$p["Project_ID"]; ?>">
                <?php
                echo (int)$p["Project_ID"] . " - " .
                     htmlspecialchars($p["Project_Name"]);
                ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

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

    <label>Role:</label><br>
    <input type="text" name="role" maxlength="50" placeholder="e.g. Coordinator">
    <br><br>

    <label>Assigned Date:</label><br>
    <input type="date" name="assigned_date">
    <br><br>

    <button type="submit">Assign Volunteer</button>

</form>

<br>
<a href="index.php">Back to Project Volunteers</a>

</body>
</html>
