
<?php
include "../db.php";

$message = "";
$old_donor_id = isset($_GET["donor_id"]) ? (int)$_GET["donor_id"] : 0;
$old_phone = isset($_GET["phone"]) ? $_GET["phone"] : "";

if ($old_donor_id <= 0 || $old_phone === "") {
    die("Invalid donor ID or phone number.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_phone = trim($_POST["new_phone"] ?? "");

    if ($new_phone === "") {
        $message = "Phone number cannot be empty.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE donor_phone
             SET Phone_Number = ?
             WHERE Donor_ID = ? AND Phone_Number = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sis",
            $new_phone,
            $old_donor_id,
            $old_phone
        );

        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                header("Location: index.php");
                exit;
            } else {
                $message = "No changes made, or the phone record was not found.";
            }
        } else {
            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "This phone number already exists for this donor.";
            } else {
                $message = "Update failed: " . mysqli_stmt_error($stmt);
            }
        }

        mysqli_stmt_close($stmt);
    }
}

$current_phone = $old_phone;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Donor Phone</title>
</head>
<body>
    <h2>Edit Donor Phone Number</h2>

    <?php if ($message !== "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <p>Donor ID: <?php echo htmlspecialchars((string)$old_donor_id); ?></p>

    <form method="POST">
        <label>New Phone Number:</label><br>
        <input
            type="text"
            name="new_phone"
            maxlength="20"
            required
            value="<?php echo htmlspecialchars($current_phone); ?>"
        >
        <br><br>
        <button type="submit">Update Phone</button>
    </form>

    <br>
    <a href="index.php">Back to Donor Phones</a>
</body>
</html>
