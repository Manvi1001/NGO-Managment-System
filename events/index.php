```php
<?php
include "../db.php";

// Delete event
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM events WHERE Event_ID = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}

// Fetch events
$sql = "SELECT Event_ID, Event_Name, Event_Date, Location
        FROM events
        ORDER BY Event_ID DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        h1 { color: #263746; }

        .add {
            display: inline-block;
            background: #198754;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263746;
            color: white;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h1>Events Management</h1>

<a class="add" href="add.php">+ Add Event</a>

<table>
    <tr>
        <th>Event ID</th>
        <th>Event Name</th>
        <th>Event Date</th>
        <th>Location</th>
        <th>Actions</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['Event_ID']; ?></td>
                <td><?php echo htmlspecialchars($row['Event_Name']); ?></td>
                <td><?php echo htmlspecialchars($row['Event_Date'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($row['Location'] ?? ''); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['Event_ID']; ?>">Edit</a>
                    |
                    <a href="index.php?delete=<?php echo $row['Event_ID']; ?>"
                       onclick="return confirm('Delete this event?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="5">No events found. Click Add Event to create one.</td>
        </tr>
    <?php } ?>
</table>

<a class="back" href="../index.php">← Back to Dashboard</a>

</body>
</html>
```