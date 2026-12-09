
<?php
include "../db.php";

$message = "";

if (isset($_GET["delete_project"], $_GET["delete_volunteer"])) {
    $project_id = (int) $_GET["delete_project"];
    $volunteer_id = (int) $_GET["delete_volunteer"];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM project_volunteer
         WHERE Project_ID = ? AND Volunteer_ID = ?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $project_id, $volunteer_id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
    } else {
        $message = "Delete failed: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT
            pv.Project_ID,
            pv.Volunteer_ID,
            pv.Role,
            pv.Assigned_Date,
            p.Project_Name,
            v.First_Name,
            v.Last_Name
        FROM project_volunteer pv
        LEFT JOIN project p ON pv.Project_ID = p.Project_ID
        LEFT JOIN volunteer v ON pv.Volunteer_ID = v.Volunteer_ID
        ORDER BY pv.Project_ID, pv.Volunteer_ID";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project Volunteers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f7f6;
        }

        h2 { color: #245b45; }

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

        a { text-decoration: none; }

        .add {
            display: inline-block;
            padding: 10px 14px;
            background: #245b45;
            color: white;
            margin-right: 12px;
        }

        .delete { color: red; }
        .edit { color: blue; }
    </style>
</head>
<body>

<h2>Project Volunteer Management</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<a class="add" href="add.php">+ Assign Volunteer</a>
<a href="../index.php">Back to Dashboard</a>

<br><br>

<table>
    <tr>
        <th>Project ID</th>
        <th>Project Name</th>
        <th>Volunteer ID</th>
        <th>Volunteer Name</th>
        <th>Role</th>
        <th>Assigned Date</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo (int)$row["Project_ID"]; ?></td>

            <td>
                <?php echo htmlspecialchars($row["Project_Name"] ?? "Unknown"); ?>
            </td>

            <td><?php echo (int)$row["Volunteer_ID"]; ?></td>

            <td>
                <?php
                echo htmlspecialchars(
                    trim(($row["First_Name"] ?? "") . " " . ($row["Last_Name"] ?? ""))
                );
                ?>
            </td>

            <td><?php echo htmlspecialchars($row["Role"] ?? ""); ?></td>

            <td><?php echo htmlspecialchars($row["Assigned_Date"] ?? ""); ?></td>

            <td>
                <a class="edit"
                   href="edit.php?project_id=<?php echo (int)$row["Project_ID"]; ?>&volunteer_id=<?php echo (int)$row["Volunteer_ID"]; ?>">
                    Edit
                </a>
                |
                <a class="delete"
                   href="index.php?delete_project=<?php echo (int)$row["Project_ID"]; ?>&delete_volunteer=<?php echo (int)$row["Volunteer_ID"]; ?>"
                   onclick="return confirm('Delete this volunteer assignment?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
