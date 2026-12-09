```php
<?php
include "../db.php";

// Delete a donor phone number
if (isset($_GET['donor_id'], $_GET['phone'])) {
    $donor_id = (int) $_GET['donor_id'];
    $phone = $_GET['phone'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM donor_phone
         WHERE Donor_ID = ? AND Phone_Number = ?"
    );

    mysqli_stmt_bind_param($stmt, "is", $donor_id, $phone);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}

// Fetch phone numbers with donor names
$sql = "SELECT dp.Donor_ID, dp.Phone_Number,
               d.First_Name, d.Last_Name
        FROM donor_phone dp
        LEFT JOIN donor d ON dp.Donor_ID = d.Donor_ID
        ORDER BY dp.Donor_ID, dp.Phone_Number";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Phone Management</title>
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

        th { background: #263746; color: white; }

        .back { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

<h1>Donor Phone Management</h1>

<a class="add" href="add.php">+ Add Phone Number</a>

<table>
    <tr>
        <th>Donor ID</th>
        <th>Donor Name</th>
        <th>Phone Number</th>
        <th>Actions</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['Donor_ID']; ?></td>
                <td>
                    <?php
                    echo htmlspecialchars(
                        trim(($row['First_Name'] ?? '') . ' ' .
                             ($row['Last_Name'] ?? ''))
                    );
                    ?>
                </td>
                <td><?php echo htmlspecialchars($row['Phone_Number']); ?></td>
                <td>
                    <a href="edit.php?donor_id=<?php echo $row['Donor_ID']; ?>&phone=<?php echo urlencode($row['Phone_Number']); ?>">Edit</a>
                    |
                    <a href="index.php?donor_id=<?php echo $row['Donor_ID']; ?>&phone=<?php echo urlencode($row['Phone_Number']); ?>"
                       onclick="return confirm('Delete this phone number?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="4">No donor phone numbers found.</td>
        </tr>
    <?php } ?>
</table>

<a class="back" href="../index.php">← Back to Dashboard</a>

</body>
</html>
```