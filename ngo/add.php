
<?php
include "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ngo_name = trim($_POST["ngo_name"] ?? "");
    $registration_number = trim($_POST["registration_number"] ?? "");
    $established_date = $_POST["established_date"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $contact_email = trim($_POST["contact_email"] ?? "");
    $phone_number = trim($_POST["phone_number"] ?? "");

    if ($ngo_name === "" || $registration_number === "") {
        $message = "NGO Name and Registration Number are required.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO ngo
            (NGO_Name, Registration_Number, Established_Date, Address, Contact_Email, Phone_Number)
            VALUES (?, ?, NULLIF(?, ''), ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $ngo_name,
            $registration_number,
            $established_date,
            $address,
            $contact_email,
            $phone_number
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "This registration number or another unique value already exists.";
            } else {
                $message = "Error adding NGO: " . mysqli_stmt_error($stmt);
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add NGO</title>
</head>
<body>

<h2>Add New NGO</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form method="POST">
    <label>NGO Name:</label><br>
    <input type="text" name="ngo_name" maxlength="100" required>
    <br><br>

    <label>Registration Number:</label><br>
    <input type="text" name="registration_number" maxlength="100" required>
    <br><br>

    <label>Established Date:</label><br>
    <input type="date" name="established_date">
    <br><br>

    <label>Address:</label><br>
    <textarea name="address" rows="3"></textarea>
    <br><br>

    <label>Contact Email:</label><br>
    <input type="email" name="contact_email" maxlength="100">
    <br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="phone_number" maxlength="20">
    <br><br>

    <button type="submit">Save NGO</button>
</form>

<br>
<a href="index.php">Back to NGO List</a>

</body>
</html>
