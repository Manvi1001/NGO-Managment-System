
<?php
require_once __DIR__ . '/../db.php';

// Delete donor securely using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM donor WHERE Donor_ID = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit();
}

// Fetch donors
$result = $conn->query(
    "SELECT Donor_ID, First_Name, Last_Name, Email, Phone, Address
     FROM donor
     ORDER BY Donor_ID DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donors - NGO Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .add-btn {
            display: inline-block;
            background: #27ae60;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #34495e;
            color: white;
        }

        .edit {
            color: #2980b9;
            text-decoration: none;
            margin-right: 10px;
        }

        .delete {
            color: #e74c3c;
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            font: inherit;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #2c3e50;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Donor Management</h1>
</div>

<div class="container">

    <a class="add-btn" href="add.php">+ Add Donor</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= (int) $row['Donor_ID'] ?></td>

                <td>
                    <?= htmlspecialchars(
                        $row['First_Name'] . ' ' . $row['Last_Name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </td>

                <td><?= htmlspecialchars($row['Email'], ENT_QUOTES, 'UTF-8') ?></td>

                <td><?= htmlspecialchars($row['Phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>

                <td><?= htmlspecialchars($row['Address'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>

                <td>
                    <a class="edit"
                       href="edit.php?id=<?= (int) $row['Donor_ID'] ?>">
                        Edit
                    </a>

                    <form method="POST"
                          action="index.php"
                          style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this donor?');">
                        <input type="hidden"
                               name="delete"
                               value="<?= (int) $row['Donor_ID'] ?>">
                        <button class="delete" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>

        <?php if ($result->num_rows === 0) { ?>
            <tr>
                <td colspan="6">No donors found.</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <a class="back" href="../index.php">← Back to Dashboard</a>

</div>

</body>
</html>

<?php
$result->free();
$conn->close();
?>
