<?php
include '../db.php';

// Delete donation
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM DONATION WHERE Donation_ID = $id"
    );

    header("Location: index.php");
    exit();
}

// Get donations
$result = mysqli_query($conn, "
    SELECT
        DN.Donation_ID,
        CONCAT(D.First_Name, ' ', D.Last_Name) AS Donor_Name,
        P.Project_Name,
        DN.Amount,
        DN.Donation_Date,
        DN.Payment_Mode
    FROM DONATION DN
    LEFT JOIN DONOR D
        ON DN.Donor_ID = D.Donor_ID
    LEFT JOIN PROJECT P
        ON DN.Project_ID = P.Project_ID
    ORDER BY DN.Donation_ID DESC
");
?>

<!DOCTYPE html>
<html>

<head>

    <title>Donation Management</title>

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
            width: 95%;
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

        th,
        td {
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
    <h1>Donation Management</h1>
</div>

<div class="container">

    <a class="add-btn" href="add.php">
        + Add Donation
    </a>

    <table>

        <tr>
            <th>ID</th>
            <th>Donor</th>
            <th>Project</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Payment Mode</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $row['Donation_ID']; ?></td>

            <td><?php echo $row['Donor_Name'] ?? 'N/A'; ?></td>

            <td><?php echo $row['Project_Name'] ?? 'N/A'; ?></td>

            <td>₹<?php echo $row['Amount']; ?></td>

            <td><?php echo $row['Donation_Date']; ?></td>

            <td><?php echo $row['Payment_Mode']; ?></td>

            <td>

                <a class="edit"
                   href="edit.php?id=<?php echo $row['Donation_ID']; ?>">
                    Edit
                </a>

                <a class="delete"
                   href="index.php?delete=<?php echo $row['Donation_ID']; ?>"
                   onclick="return confirm('Are you sure you want to delete this donation?');">
                    Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

    <a class="back" href="../index.php">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>