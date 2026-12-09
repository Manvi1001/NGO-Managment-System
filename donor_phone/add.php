```php
<?php
include "../db.php";

$message = "";

// Fetch donors for the dropdown
$donors = mysqli_query(
    $conn,
    "SELECT Donor_ID, First_Name, Last_Name
     FROM donor
     ORDER BY First_Name"
);

if (!$donors) {
    die("Could not load donors: " . mysqli_error($conn));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $donor_id = filter_input(INPUT_POST, "donor_id", FILTER_VALIDATE_INT);
    $phone = trim($_POST["phone_number"] ?? "");

    if (!$donor_id || $donor_id < 1) {
        $message = "Please select a valid donor.";
    } elseif ($phone === "" || strlen($phone) > 20) {
        $message = "Enter a phone number of up to 20 characters.";
    } else {
        // Check that the donor exists
        $check = mysqli_prepare(
            $conn,
            "SELECT Donor_ID FROM donor WHERE Donor_ID = ?"
        );
        mysqli_stmt_bind_param($check, "i", $donor_id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        $donor_exists = mysqli_stmt_num_rows($check) > 0;
        mysqli_stmt_close($check);

        if (!$donor_exists) {
            $message = "The selected donor does not exist.";
        } else {
            // Prevent duplicate phone numbers for the same donor
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO donor_phone (Donor_ID, Phone_Number)
                 VALUES (?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "is", $donor_id, $phone);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            } else {
                if (mysqli_stmt_errno($stmt) == 1062) {
                    $message = "This phone number is already registered for that donor.";
                } else {
                    $message = "Error: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Donor Phone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 8px;
        }

        h1 { color: #263746; }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 11px 18px;
            background: #198754;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error { color: #dc3545; }
        a { display: inline-block; margin-top: 18px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Add Donor Phone</h1>

    <?php if ($message !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">
        <label>Select Donor *</label>
        <select name="donor_id" required>
            <option value="">-- Choose a donor --</option>

            <?php while ($donor = mysqli_fetch_assoc($donors)) { ?>
                <option value="<?php echo $donor['Donor_ID']; ?>"
                    <?php echo (($_POST['donor_id'] ?? '') == $donor['Donor_ID']) ? 'selected' : ''; ?>>
                    <?php
                    echo $donor['Donor_ID'] . " - " .
                        htmlspecialchars($donor['First_Name'] . ' ' . $donor['Last_Name']);
                    ?>
                </option>
            <?php } ?>
        </select>

        <label>Phone Number *</label>
        <input
            type="text"
            name="phone_number"
            maxlength="20"
            value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>"
            required
        >

        <button type="submit">Save Phone Number</button>
    </form>

    <a href="index.php">← Back to Donor Phones</a>
</div>

</body>
</html>
```