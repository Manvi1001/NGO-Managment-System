```php
<?php
include '../db.php';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM VOLUNTEER WHERE Volunteer_ID = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM VOLUNTEER ORDER BY Volunteer_ID DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volunteers Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 30px;
        }

        h1 { color: #2c3e50; }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin-right: 8px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .add { background: #27ae60; }
        .back { background: #7f8c8d; }
        .edit { background: #2980b9; }
        .delete { background: #e74c3c; }

        table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
    </style>
</head>
<body>

<h1>Volunteers Management</h1>

<a class="btn add" href="add.php">+ Add Volunteer</a>
<a class="btn back" href="../index.php">Back to Dashboard</a>

<table>
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Skills</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['Volunteer_ID'] ?></td>
        <td><?= htmlspecialchars($row['First_Name']) ?></td>
        <td><?= htmlspecialchars($row['Last_Name']) ?></td>
        <td><?= htmlspecialchars($row['Email']) ?></td>
        <td><?= htmlspecialchars($row['Phone'] ?? '') ?></td>
        <td><?= htmlspecialchars($row['Skills'] ?? '') ?></td>
        <td>
            <a class="btn edit"
               href="edit.php?id=<?= $row['Volunteer_ID'] ?>">Edit</a>

            <a class="btn delete"
               href="index.php?delete=<?= $row['Volunteer_ID'] ?>"
               onclick="return confirm('Are you sure you want to delete this volunteer?')">
               Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
```