
<?php
include '../db.php';

$sql = "SELECT vp.Volunteer_ID, vp.Phone_Number,
               v.First_Name, v.Last_Name
        FROM volunteer_phone vp
        JOIN volunteer v ON vp.Volunteer_ID = v.Volunteer_ID
        ORDER BY vp.Volunteer_ID";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Phones</title>
    <style>
        body { font-family: Arial; margin: 30px; background: #f4f6f9; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #243b53; color: white; }
        a, button { padding: 6px 10px; text-decoration: none; }
    </style>
</head>
<body>

<h1>Volunteer Phone Numbers</h1>
<p><a href="add.php">+ Add Phone Number</a></p>

<table>
<tr>
    <th>Volunteer ID</th>
    <th>Volunteer Name</th>
    <th>Phone Number</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['Volunteer_ID']) ?></td>
    <td><?= htmlspecialchars($row['First_Name'] . ' ' . $row['Last_Name']) ?></td>
    <td><?= htmlspecialchars($row['Phone_Number']) ?></td>
    <td>
        <a href="edit.php?id=<?= urlencode($row['Volunteer_ID']) ?>&phone=<?= urlencode($row['Phone_Number']) ?>">Edit</a>
        <a href="delete.php?id=<?= urlencode($row['Volunteer_ID']) ?>&phone=<?= urlencode($row['Phone_Number']) ?>"
           onclick="return confirm('Delete this phone number?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<p><a href="../index.php">Back to Dashboard</a></p>
</body>
</html>
