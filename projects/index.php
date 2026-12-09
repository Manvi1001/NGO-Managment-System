
<?php
include '../db.php';

$sql = "SELECT * FROM PROJECT ORDER BY Project_ID DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching projects: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
        }

        .add-btn {
            background: #27ae60;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            color: #2c3e50;
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>Projects Management</h1>

        <a href="add.php" class="add-btn">+ Add Project</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Project ID</th>
                    <th>Project Name</th>
                    <th>Description</th>
                    <th>Start Date</th>
                    <th>Target Amount</th>
                    <th>Current Amount</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Project_ID']) ?></td>
                            <td><?= htmlspecialchars($row['Project_Name']) ?></td>
                            <td><?= htmlspecialchars($row['Description'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['Start_Date'] ?? '') ?></td>
                            <td>₹<?= number_format((float)$row['Target_Amount'], 2) ?></td>
                            <td>₹<?= number_format((float)$row['Current_Amount'], 2) ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6">No projects found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <a href="../index.php" class="back">← Back to Dashboard</a>

</div>
</body>
</html>
