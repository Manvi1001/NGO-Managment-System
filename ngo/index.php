
<?php
include "../db.php";

if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];

    $stmt = mysqli_prepare($conn, "DELETE FROM ngo WHERE NGO_ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Delete failed: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

$result = mysqli_query($conn, "SELECT * FROM ngo ORDER BY NGO_ID DESC");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NGO Management</title>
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
        th { background: #245b45; color: white; }
        a { text-decoration: none; }
        .add {
            display: inline-block;
            padding: 10px 14px;
            background: #245b45;
            color: white;
            margin-bottom: 15px;
        }
        .edit { color: blue; }
        .delete { color: red; }
    </style>
</head>
<body>

<h2>NGO Management</h2>

<?php if (isset($error)) { ?>
    <p><?php echo htmlspecialchars($error); ?></p>
<?php } ?>

<a class="add" href="add.php">+ Add NGO</a>
<a href="../index.php">Back to Dashboard</a>

<br><br>

<table>
    <tr>
        <th>NGO ID</th>
        <th>NGO Name</th>
        <th>Registration Number</th>
        <th>Established Date</th>
        <th>Address</th>
        <th>Contact Email</th>
        <th>Phone Number</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row["NGO_ID"]); ?></td>
            <td><?php echo htmlspecialchars($row["NGO_Name"]); ?></td>
            <td><?php echo htmlspecialchars($row["Registration_Number"]); ?></td>
            <td><?php echo htmlspecialchars($row["Established_Date"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["Address"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["Contact_Email"] ?? ""); ?></td>
            <td><?php echo htmlspecialchars($row["Phone_Number"] ?? ""); ?></td>
            <td>
                <a class="edit" href="edit.php?id=<?php echo (int)$row["NGO_ID"]; ?>">Edit</a>
                |
                <a class="delete"
                   href="index.php?delete=<?php echo (int)$row["NGO_ID"]; ?>"
                   onclick="return confirm('Are you sure you want to delete this NGO?')">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
