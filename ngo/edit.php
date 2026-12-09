
<?php
include "../db.php";

$message = "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    die("Invalid NGO ID.");
}

$stmt = mysqli_prepare($conn, "SELECT * FROM ngo WHERE NGO_ID = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$ngo = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$ngo) {
    die("NGO not found.");
}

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
            "UPDATE ngo
             SET NGO_Name = ?,
                 Registration_Number = ?,
                 Established_Date = NULLIF(?, ''),
                 Address = ?,
                 Contact_Email = ?,
                 Phone_Number = ?
             WHERE NGO_ID = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $ngo_name,
            $registration_number,
            $established_date,
            $address,
            $contact_email,
            $phone_number,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "That registration number or another unique value is already in use.";
            } else {
                $message = "Update failed: " . mysqli_stmt_error($stmt);
            }
        }

        mysqli_stmt_close($stmt);
    }

    $ngo["NGO_Name"] = $ngo_name;
    $ngo["Registration_Number"] = $registration_number;
    $ngo["Established_Date"] = $established_date;
    $ngo["Address"] = $address;
    $ngo["Contact_Email"] = $contact_email;
    $ngo["Phone_Number"] = $phone_number;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit NGO</title>
</head>
<body>

<h2>Edit NGO Details</h2>

<?php if ($message !== "") { ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php } ?>

<form method="POST">
    <label>NGO Name:</label><br>
    <input type="text" name="ngo_name" maxlength="100"
           value="<?php echo htmlspecialchars($ngo["NGO_Name"] ?? ""); ?>" required>
    <br><br>

    <label>Registration Number:</label><br>
    <input type="text" name="registration_number" maxlength="100"
           value="<?php echo htmlspecialchars($ngo["Registration_Number"] ?? ""); ?>" required>
    <br><br>

    <label>Established Date:</label><br>
    <input type="date" name="established_date"
           value="<?php echo htmlspecialchars($ngo["Established_Date"] ?? ""); ?>">
    <br><br>

    <label>Address:</label><br>
    <textarea name="address" rows="3"><?php echo htmlspecialchars($ngo["Address"] ?? ""); ?></textarea>
    <br><br>

    <label>Contact Email:</label><br>
    <input type="email" name="contact_email" maxlength="100"
           value="<?php echo htmlspecialchars($ngo["Contact_Email"] ?? ""); ?>">
    <br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="phone_number" maxlength="20"
           value="<?php echo htmlspecialchars($ngo["Phone_Number"] ?? ""); ?>">
    <br><br>

    <button type="submit">Update NGO</button>
</form>

<br>
<a href="index.php">Back to NGO List</a>

</body>
</html>
