
<?php
include "../db.php";

// Delete beneficiary
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM BENEFICIARY WHERE Beneficiary_ID = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}

// Fetch beneficiaries
$result = mysqli_query(
    $conn,
    "SELECT * FROM BENEFICIARY ORDER BY Beneficiary_ID DESC"
);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beneficiaries Management | NGO</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 30px;
            color: #243247;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        h1 {
            margin-top: 0;
            color: #176b55;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            background: #176b55;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back {
            display: inline-block;
            margin: 15px 0;
            color: #176bba;
            text-decoration: none;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #eaf2ef;
        }

        tr:hover {
            background: #f8fafc;
        }

        .edit {
            color: #176bba;
            text-decoration: none;
        }

        .delete {
            color: #c62828;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="top">
        <div>
            <h1>Beneficiaries Management</h1>
            <p>Manage people receiving assistance from the NGO.</p>
        </div>

        <a class="button" href="add.php">+ Add Beneficiary</a>
    </div>

    <a class="back" href="../index.php">
        &larr; Back to Dashboard
    </a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Contact Number</th>
                    <th>Address</th>
                    <th>Assistance Type</th>
                    <th>Age</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars((string)$row['Beneficiary_ID']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['First_Name'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['Last_Name'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['Contact_Number'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['Address'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['Assistance_Type'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string)($row['Age'] ?? '')) ?>
                        </td>

                        <td>
                            <a class="edit"
                               href="edit.php?id=<?= (int)$row['Beneficiary_ID'] ?>">
                                Edit
                            </a>

                            |

                            <a class="delete"
                               href="index.php?delete=<?= (int)$row['Beneficiary_ID'] ?>"
                               onclick="return confirm('Are you sure you want to delete this beneficiary?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8" class="empty">
                        No beneficiaries found. Click Add Beneficiary to add one.
                    </td>
                </tr>

            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
