
<?php
include "../db.php";

$message = "";

if (isset($_GET["delete_volunteer"], $_GET["delete_skill"])) {
    $volunteer_id = (int) $_GET["delete_volunteer"];
    $skill = $_GET["delete_skill"];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM volunteer_skills
         WHERE Volunteer_ID = ? AND Skill = ?"
    );

    mysqli_stmt_bind_param($stmt, "is", $volunteer_id, $skill);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
    } else {
        $message = "Delete failed: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT vs.Volunteer_ID, vs.Skill,
               v.First_Name, v.Last_Name
        FROM volunteer_skills vs
        LEFT JOIN volunteer v
        ON vs.Volunteer_ID = v.Volunteer_ID
        ORDER BY vs.Volunteer_ID, vs.Skill";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Skills</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f7f6;
        }

        h2 {
            color: #245b45;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #245b45;
            color: white;
        }

        a {
            text-decoration: none;
        }

        .add {
            display: inline-block;
            padding: 10px 14px;
            background: #245b45;
            color: white;
            margin-right: 12px;
        }

        .edit {
            color: blue;
        }

        .delete {
            color: red;
        }
    </style>
</head>
<body>

<h2>Volunteer Skills Management</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<a class="add" href="add.php">+ Add Skill</a>
<a href="../index.php">Back to Dashboard</a>

<br><br>

<table>
    <tr>
        <th>Volunteer ID</th>
        <th>Volunteer Name</th>
        <th>Skill</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo (int)$row["Volunteer_ID"]; ?></td>

            <td>
                <?php
                echo htmlspecialchars(
                    trim(($row["First_Name"] ?? "") . " " .
                         ($row["Last_Name"] ?? ""))
                );
                ?>
            </td>

            <td><?php echo htmlspecialchars($row["Skill"]); ?></td>

            <td>
                <a class="edit"
                   href="edit.php?volunteer_id=<?php echo (int)$row["Volunteer_ID"]; ?>&skill=<?php echo urlencode($row["Skill"]); ?>">
                    Edit
                </a>
                |
                <a class="delete"
                   href="index.php?delete_volunteer=<?php echo (int)$row["Volunteer_ID"]; ?>&delete_skill=<?php echo urlencode($row["Skill"]); ?>"
                   onclick="return confirm('Delete this skill?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
