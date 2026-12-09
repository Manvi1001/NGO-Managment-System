```php
<?php
include '../db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name']);
    $last = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $skills = trim($_POST['skills']);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO VOLUNTEER
        (First_Name, Last_Name, Email, Phone, Skills)
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt, "sssss", $first, $last, $email, $phone, $skills
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Unable to add volunteer. Check whether the email already exists.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Volunteer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 30px;
        }

        form {
            background: white;
            padding: 25px;
            max-width: 500px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }

        button {
            background: #27ae60;
            color: white;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h1>Add Volunteer</h1>

<form method="POST">
    <label>First Name *</label>
    <input type="text" name="first_name" required>

    <label>Last Name *</label>
    <input type="text" name="last_name" required>

    <label>Email *</label>
    <input type="email" name="email" required>

    <label>Phone</label>
    <input type="text" name="phone">

    <label>Skills</label>
    <textarea name="skills" placeholder="Teaching, Event Management"></textarea>

    <button type="submit">Save Volunteer</button>
    <a href="index.php">Cancel</a>
</form>

<?php if ($error !== '') { ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php } ?>

</body>
</html>
```