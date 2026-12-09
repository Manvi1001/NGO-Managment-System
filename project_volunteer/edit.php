
<?php
include "../db.php";

$message = "";

$project_id = isset($_GET["project_id"])
    ? (int)$_GET["project_id"] : (int)($_POST["project_id"] ?? 0);

$volunteer_id = isset($_GET["volunteer_id"])
    ? (int)$_GET["volunteer_id"] : (int)($_POST["volunteer_id"] ?? 0);

if ($project_id <= 0 || $volunteer_id <= 0) {
    die("Invalid project ID or volunteer ID.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT Role, Assigned_Date
     FROM project_volunteer
     WHERE Project_ID = ? AND Volunteer_ID = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $project_id, $volunteer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$assignment = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$assignment) {
    die("Project volunteer assignment not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $role = trim($_POST["role"] ?? "");
    $assigned_date = $_POST["assigned_date"] ?? "";

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE project_volunteer
         SET Role = NULLIF(?, ''),
             Assigned_Date = NULLIF(?, '')
         WHERE Project_ID = ? AND Volunteer_ID = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssii",
        $role,
        $assigned_date,
        $project_id,
        $volunteer_id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
    } else {
        $message = "Update failed: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }

    $assignment["Role"] = $role;
    $assignment["Assigned_Date"] = $assigned_date;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Project Volunteer</title>
</head>
<body>

<h2>Edit Project Volunteer Assignment</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<p>Project ID: <?php echo $project_id; ?></p>
<p>Volunteer ID: <?php echo $volunteer_id; ?></p>

<form method="POST">
    <input type="hidden" name="project_id"
           value="<?php echo $project_id; ?>">

    <input type="hidden" name="volunteer_id"
           value="<?php echo $volunteer_id; ?>">

    <label>Role:</label><br>
    <input type="text" name="role" maxlength="50"
           value="<?php echo htmlspecialchars($assignment["Role"] ?? ""); ?>">
    <br><br>

    <label>Assigned Date:</label><br>
    <input type="date" name="assigned_date"
           value="<?php echo htmlspecialchars($assignment["Assigned_Date"] ?? ""); ?>">
    <br><br>

    <button type="submit">Update Assignment</button>
</form>

<br>
<a href="index.php">Back to Project Volunteers</a>

</body>
</html>
