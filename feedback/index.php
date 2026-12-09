```php
<?php
include "../db.php";

// Delete feedback
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM feedback WHERE Feedback_ID = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}

// Fetch feedback
$sql = "SELECT Feedback_ID, Feedbacker_Name, Message, Feedback_Date
        FROM feedback
        ORDER BY Feedback_ID DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        h1 {
            color: #263746;
        }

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

        .message {
            max-width: 400px;
            overflow-wrap: anywhere;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<h1>Feedback Management</h1>

<a class="add" href="add.php">+ Add Feedback</a>

<table>
    <tr>
        <th>ID</th>
        <th>Feedbacker Name</th>
        <th>Message</th>
        <th>Feedback Date</th>
        <th>Actions</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>
                    <?php echo $row['Feedback_ID']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['Feedbacker_Name']); ?>
                </td>

                <td class="message">
                    <?php echo nl2br(htmlspecialchars($row['Message'] ?? '')); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['Feedback_Date'] ?? ''); ?>
                </td>

                <td>
                    <a href="edit.php?id=<?php echo $row['Feedback_ID']; ?>">
                        Edit
                    </a>
                    |
                    <a href="index.php?delete=<?php echo $row['Feedback_ID']; ?>"
                       onclick="return confirm('Are you sure you want to delete this feedback?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="5">No feedback found. Click Add Feedback to create one.</td>
        </tr>

    <?php } ?>
</table>

<a class="back" href="../index.php">← Back to Dashboard</a>

</body>
</html>
```