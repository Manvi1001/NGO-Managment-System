<?php
include '../db.php';

if (!isset($_GET['id'])) {
    die("Donor ID not found.");
}

$id = $_GET['id'];

// Get donor details
$result = mysqli_query($conn, "SELECT * FROM DONOR WHERE Donor_ID = $id");

if (mysqli_num_rows($result) == 0) {
    die("Donor not found.");
}

$donor = mysqli_fetch_assoc($result);

// Update donor
if (isset($_POST['update'])) {

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE DONOR SET
            First_Name = '$first_name',
            Last_Name = '$last_name',
            Email = '$email',
            Phone = '$phone',
            Address = '$address'
            WHERE Donor_ID = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Donor</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2980b9;
            color: white;
            border: none;
            cursor: pointer;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Edit Donor</h1>

    <form method="POST">

        <label>First Name</label>
        <input
            type="text"
            name="first_name"
            value="<?php echo htmlspecialchars($donor['First_Name']); ?>"
            required
        >

        <label>Last Name</label>
        <input
            type="text"
            name="last_name"
            value="<?php echo htmlspecialchars($donor['Last_Name']); ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($donor['Email']); ?>"
            required
        >

        <label>Phone</label>
        <input
            type="text"
            name="phone"
            value="<?php echo htmlspecialchars($donor['Phone']); ?>"
        >

        <label>Address</label>
        <textarea name="address"><?php echo htmlspecialchars($donor['Address']); ?></textarea>

        <button type="submit" name="update">
            Update Donor
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Donors
    </a>

</div>

</body>
</html>